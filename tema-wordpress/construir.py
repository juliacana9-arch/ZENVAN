# Arma el tema de WordPress a partir del sitio HTML:
#   - copia estilos, scripts e imágenes del diseño a zenvan/assets/
#   - prepara el contenido inicial (equipos, preguntas, fotos y PDF) en zenvan/seed/ para el instalador
#   - genera ../zenvan-tema-wordpress.zip (el archivo que se sube en WordPress)
#
#   python construir.py            -> arma y crea el .zip
#   python construir.py --local    -> además copia el tema al WordPress de prueba local
import html, json, re, shutil, sys, zipfile
from pathlib import Path

AQUI = Path(__file__).resolve().parent
SITIO = AQUI.parent
TEMA = AQUI / "zenvan"
SEED = TEMA / "seed"
ZIP = SITIO / "zenvan-tema-wordpress.zip"
LOCAL = Path(r"C:/Users/Julia/AppData/Local/Temp/zvwp/wordpress/wp-content/themes/zenvan")

DISENO = [
    "cielo-atardecer-obra.webp",
    "excavadora-zenvan-ze360c-brazo.webp", "excavadora-zenvan-ze360c-brazo-960.webp",
    "excavadora-zenvan-ze360c-cuerpo.webp", "excavadora-zenvan-ze360c-cuerpo-960.webp",
    "logo-zenvan.png", "obra-maquinaria-pesada-guatemala-fondo.webp", "og-zenvan-maquinaria-pesada-guatemala.jpg",
]


def leer(nombre):
    return (SITIO / nombre).read_text(encoding="utf-8")


def copiar(origen, destino):
    destino.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy2(origen, destino)


def texto(fragmento):
    """HTML -> texto plano."""
    return html.unescape(re.sub(r"<[^>]+>", "", fragmento)).strip()


# ---------- 1. Diseño: estilos, scripts e imágenes ----------
copiar(SITIO / "css/zenvan.css", TEMA / "assets/css/zenvan.css")
for js in ("zenvan.js", "catalogo.js"):
    copiar(SITIO / "js" / js, TEMA / "assets/js" / js)
for img in DISENO:
    copiar(SITIO / "img" / img, TEMA / "assets/img" / img)
copiar(SITIO / "favicon.svg", TEMA / "assets/img/favicon.svg")
copiar(SITIO / "apple-touch-icon.png", TEMA / "assets/img/apple-touch-icon.png")

# ---------- 2. Contenido inicial ----------
if SEED.exists():
    shutil.rmtree(SEED)
SEED.mkdir()

cat_html = leer("catalogo.html")
datos = json.loads(re.search(r'<script type="application/json" id="catalogData">(.*?)</script>', cat_html, re.S).group(1))

# Categorías en el orden de los botones del catálogo
categorias, por_nombre = [], {}
for i, (slug, nombre) in enumerate(re.findall(r'<button class="chip" type="button" data-cat="([^"]+)" aria-pressed="[^"]+">([^<]+?) <span', cat_html)):
    if slug == "todos":
        continue
    nombre = html.unescape(nombre).strip()
    categorias.append({"slug": slug, "nombre": nombre, "orden": len(categorias) + 1})
    por_nombre[nombre] = slug

# Datos de cada tarjeta: foto y «datos clave»
tarjetas = {}
for m in re.finditer(r'<li class="pc reveal" id="([^"]+)".*?<img src="([^"]+)".*?<ul class="pc-chips"[^>]*>(.*?)</ul>', cat_html, re.S):
    tarjetas[m.group(1)] = (m.group(2), [texto(x) for x in re.findall(r"<li>(.*?)</li>", m.group(3))])

inicio = leer("index.html")
destacados = re.findall(r'class="pc-open" href="catalogo\.html#([^"]+)"', inicio)


def a_seed(ruta_sitio, carpeta):
    origen = SITIO / ruta_sitio
    rel = f"{carpeta}/{origen.name}"
    copiar(origen, SEED / rel)
    return rel


equipos = []
for orden, p in enumerate(datos["products"], 1):
    foto, chips = tarjetas[p["id"]]
    equipos.append({
        "id": p["id"], "name": p["name"], "brand": p["brandKey"], "cat": por_nombre[p["cat"]],
        "desc": p["desc"], "datos": chips, "specs": p["specs"], "features": p["features"],
        "rent": p["rent"], "warranty": p["warranty"], "note": p["note"],
        "card": a_seed(foto, "productos"),
        "gallery": [a_seed(g, "galeria") for g in p["gallery"]],
        "pdf": a_seed(p["pdf"], "fichas") if p["pdf"] else None,
        "destacado": p["id"] in destacados, "orden": orden * 10,
    })

preguntas = [{"q": texto(q), "a": texto(a)} for q, a in re.findall(r"<details>\s*<summary>(.*?)<svg.*?</summary>\s*<p>(.*?)</p>\s*</details>", inicio, re.S)]

pilas = {}
for pagina, archivo in (("inicio", "index.html"), ("nosotros", "nosotros.html")):
    fotos = []
    for cap, src, alt in re.findall(r'<div class="stack-card" data-depth="\d+" data-caption="([^"]*)"><img src="([^"]+)"[^>]*? alt="([^"]*)"', leer(archivo)):
        fotos.append({"file": a_seed(src, f"pilas/{pagina}"), "caption": html.unescape(cap), "alt": html.unescape(alt)})
    pilas[pagina] = fotos

semilla = {"categorias": categorias, "equipos": equipos, "preguntas": preguntas, "pilas": pilas}
(SEED / "datos.json").write_text(json.dumps(semilla, ensure_ascii=False, indent=1), encoding="utf-8")
print(f"Contenido: {len(categorias)} categorías, {len(equipos)} equipos ({sum(e['destacado'] for e in equipos)} en el Inicio), "
      f"{len(preguntas)} preguntas, pilas {[len(v) for v in pilas.values()]}")

# ---------- 3. Paquete .zip ----------
if ZIP.exists():
    ZIP.unlink()
with zipfile.ZipFile(ZIP, "w", zipfile.ZIP_DEFLATED) as z:
    for f in sorted(TEMA.rglob("*")):
        if f.is_file():
            z.write(f, Path("zenvan") / f.relative_to(TEMA))
print(f"Tema listo: {ZIP.name} ({ZIP.stat().st_size / 1024 / 1024:.1f} MB)")

if "--local" in sys.argv:
    if LOCAL.exists():
        shutil.rmtree(LOCAL)
    shutil.copytree(TEMA, LOCAL)
    print("Copiado al WordPress de prueba.")
