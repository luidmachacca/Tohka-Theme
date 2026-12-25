<p align="center">
  <img src="screenshot.png" alt="Vista " width="1000">
</p>


# Tohka Theme

> **Proyecto académico y personal de aprendizaje.**
> Este tema **no es un producto profesional**, no está pensado para producción
> y se ofrece **sin garantía ni soporte**. Su objetivo es practicar el
> desarrollo de temas de WordPress con PHP, CSS, JavaScript y Git/GitHub.

Tema de WordPress ligero y minimalista, en desarrollo, pensado como ejercicio
de aprendizaje para blogs, portafolios y sitios corporativos sencillos.

## Estado del proyecto

- **Tipo:** proyecto académico / personal
- **Estado:** en desarrollo, no apto para producción
- **Versión del tema:** 1.0.0 (ver cabecera de `style.css`)
- **Autor declarado en `style.css`:** Beyond the Horizon Team

## Requisitos

- WordPress 6.0 o superior (probado hasta 6.5, según `style.css`)
- PHP 7.4 o superior
- Un entorno local o servidor con WordPress ya instalado para probarlo

## Instalación (solo para pruebas locales)

1. Copia esta carpeta en tu instalación de WordPress como:

   ```text
   wp-content/themes/tohka/
   ```

   O bien clónala directamente ahí:

   ```bash
   cd wp-content/themes
   git clone https://github.com/luidmachacca/Tohka-Theme.git tohka
   ```

2. En el panel de WordPress entra en **Apariencia → Temas** y activa **Tohka Theme**.

## Estructura del proyecto

```text
tohka/
├── footer.php
├── functions.php          # Solo carga los módulos de /inc
├── header.php
├── index.php
├── screenshot.png
├── style.css              # Cabecera del tema (nombre, versión, licencia)
├── inc/
│   ├── assets.php         # Encolado de estilos y scripts
│   ├── setup.php          # Soporte del tema y menú principal
│   └── sidebar.php        # Registro del sidebar y widgets
└── template-parts/
    └── navbar.php         # Plantilla de la barra de navegación
```

## Funcionalidades implementadas

Definidas en `inc/setup.php`, `inc/sidebar.php` y `inc/assets.php`:

- Título dinámico controlado por WordPress (`title-tag`)
- Soporte para imágenes destacadas (`post-thumbnails`)
- Compatibilidad HTML5 en formularios, comentarios, galerías y textos
- Soporte para bloques anchos (`align-wide`: Gutenberg / Elementor)
- Menú principal registrado como `primary` («Menú Principal»)
- Sidebar principal registrado como `sidebar-1` («Sidebar Principal»)
- Arquitectura modular: `functions.php` únicamente carga los archivos de `inc/`

## Limitaciones conocidas

- Proyecto de aprendizaje en desarrollo: **no usar en producción**.
- `inc/assets.php` referencia `assets/css/ani.css` y `assets/js/main.js`,
  pero la carpeta `assets/` todavía no existe en el repositorio.
- El encolado de la hoja principal `style.css` está comentado en
  `inc/assets.php` por ahora.
- `template-parts/navbar.php` existe, pero `header.php` aún no lo incluye.

## Licencia

GPL v2 o posterior, tal como se declara en la cabecera de `style.css`.
