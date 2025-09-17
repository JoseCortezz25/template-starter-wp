# Arquitectura CSS - WordPress + Tailwind CSS v4

Esta arquitectura CSS está diseñada para mantener un código organizado, escalable y fácil de mantener usando Tailwind CSS v4 con la directiva `@apply`.

## 📁 Estructura de carpetas

```
src/css/
├── styles.css              # Archivo principal
├── base/                   # Estilos base y configuraciones globales
│   ├── _reset.css          # Reset y configuraciones globales
│   ├── _typography.css     # Tipografías personalizadas
│   └── _utilities.css      # Utilidades personalizadas
├── components/             # Componentes reutilizables
│   ├── _buttons.css        # Estilos de botones
│   ├── _cards.css          # Tarjetas y contenedores
│   ├── _forms.css          # Formularios
│   ├── _navigation.css     # Navegación y menús
│   └── _modal.css          # Modales y overlays
├── layout/                 # Estructura del sitio
│   ├── _header.css         # Header del sitio
│   ├── _footer.css         # Footer del sitio
│   └── _sidebar.css        # Barras laterales
└── pages/                  # Estilos específicos de páginas
    ├── _home.css           # Página de inicio
    ├── _about.css          # Página about
    └── _contact.css        # Página de contacto
```

## 🎨 Cómo usar los componentes

### Botones
```html
<!-- Botón primario -->
<button class="btn-primary">Botón primario</button>

<!-- Botón secundario -->
<button class="btn-secondary">Botón secundario</button>

<!-- Botón outline -->
<button class="btn-outline">Botón outline</button>

<!-- Botón pequeño -->
<button class="btn-primary btn-sm">Botón pequeño</button>
```

### Tarjetas
```html
<!-- Tarjeta básica -->
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Título</h3>
  </div>
  <div class="card-body">
    <p class="card-text">Contenido de la tarjeta</p>
  </div>
</div>

<!-- Tarjeta con imagen -->
<div class="card-image">
  <img src="imagen.jpg" alt="Imagen">
  <div class="card-body">
    <h3 class="card-title">Título</h3>
    <p class="card-text">Contenido</p>
  </div>
</div>
```

### Tipografía
```html
<!-- Títulos -->
<h1 class="heading-primary">Título principal</h1>
<h2 class="heading-secondary">Título secundario</h2>

<!-- Texto del cuerpo -->
<p class="text-body">Texto normal</p>
<p class="text-lead">Texto destacado</p>
<p class="text-small">Texto pequeño</p>

<!-- Enlaces -->
<a href="#" class="link-primary">Enlace primario</a>
<a href="#" class="link-secondary">Enlace secundario</a>
```

### Contenedores y utilidades
```html
<!-- Contenedores -->
<div class="container-custom">Contenedor principal</div>
<div class="container-narrow">Contenedor estrecho</div>

<!-- Espaciado de secciones -->
<section class="section-padding">Sección con padding estándar</section>
<section class="section-padding-sm">Sección con padding pequeño</section>

<!-- Gradientes -->
<div class="bg-gradient-primary">Fondo con gradiente primario</div>
<div class="bg-gradient-secondary">Fondo con gradiente secundario</div>
```

## 🎯 Breakpoints personalizados

```css
/* Disponibles en todo el sitio */
--breakpoint-mobile: 480px;      /* mobile: */
--breakpoint-tablet: 640px;      /* tablet: */
--breakpoint-laptop: 1024px;     /* laptop: */
--breakpoint-desktop: 1280px;    /* desktop: */
--breakpoint-lg-desktop: 1536px; /* lg-desktop: */
--breakpoint-xl-desktop: 1920px; /* xl-desktop: */
--breakpoint-xxl-desktop: 2560px;/* xxl-desktop: */
```

Uso:
```html
<div class="mobile:text-sm tablet:text-base laptop:text-lg">
  Texto responsivo
</div>
```

## 🎨 Colores personalizados

```css
/* Paleta de colores ejemplo */
--color-primary-beige: #ffedda;
--color-black-300: #d0d2d3;
--color-cyan: #35e0ff;
--color-morado-2: #b04efd;
--color-morado-p: #8a38f5;
--color-naranja-1: #fb873c;
--color-naranja-2: #f96616;
--color-negro: #010001;
--color-rosado: #fe62c5;
--color-rojo: #e60a46;
```

Uso:
```html
<div class="bg-morado-p text-primary-beige">
  Contenido con colores personalizados
</div>
```

## ✨ Tipografía personalizada

```css
/* Tamaños personalizados */
--text-headline-desktop-h1: 64px; /* text-headline-desktop-h1 */
--text-headline-desktop-h2: 48px; /* text-headline-desktop-h2 */
```

## 📝 Mejores prácticas

1. **Usa @apply en archivos separados**: Mantén los componentes organizados en archivos específicos
2. **Nomenclatura consistente**: Usa prefijos claros (btn-, card-, heading-, etc.)
3. **Responsive first**: Diseña primero para móvil, luego escala hacia arriba
4. **Evita !important**: Usa especificidad CSS adecuada
5. **Documenta componentes complejos**: Agrega comentarios para componentes con lógica compleja

## 🚀 Compilación

Para compilar los estilos:

```bash
# Desarrollo con watch
npm run watch

# Build para producción
npm run build
```

## 📦 Agregar nuevos componentes

1. Crea un archivo `_nuevo-componente.css` en la carpeta correspondiente
2. Define las clases usando `@apply`
3. Importa el archivo en `styles.css`
4. Compila los estilos

Ejemplo:
```css
/* components/_alerts.css */
.alert {
  @apply p-4 rounded-lg border border-gray-200;
}

.alert-success {
  @apply alert bg-green-50 text-green-800 border-green-200;
}
```

```css
/* styles.css */
@import "./components/_alerts.css";
```
