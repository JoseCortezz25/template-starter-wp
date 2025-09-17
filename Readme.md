# WordPress Theme Development Skeleton

Welcome to the WordPress Theme Development Skeleton! This project serves as a boilerplate for creating a WordPress theme, providing a structured architecture and pre-configured .git setup. It includes a docker-compose.yml file for easy project setup and management.

## Table of Contents
- [Project Description](#project-description)
- [Prerequisites](#prerequisites)
- [Project Structure](#project-structure)
- [Getting Started](#getting-started)
- [Frontend Development with Vite and Tailwind CSS](#frontend-development-with-vite-and-tailwind-css)
- [Configuration](#configuration)
- [Troubleshooting](#troubleshooting)

## Project Description
This repository is designed as a modern skeleton for developing custom WordPress themes. It includes:

- **Docker setup** for easy WordPress installation
- **Vite** as the build tool for fast development
- **Tailwind CSS v4** for modern styling
- **Auto-rebuild** functionality for seamless development
- **Pre-configured theme structure** ready for customization

The project combines the power of modern frontend tooling with WordPress development, providing a streamlined workflow for theme creation.

## Prerequisites
Before you begin, ensure you have the following tools installed on your system:

- **Docker:** [Download and Install Docker](https://www.docker.com/get-started)
- **Docker Compose:** [Download and Install Docker Compose](https://docs.docker.com/compose/install/)
- **Node.js (v16 or higher):** [Download and Install Node.js](https://nodejs.org/)
- **npm or pnpm:** Comes with Node.js (npm) or [install pnpm](https://pnpm.io/installation)

Make sure to follow the installation instructions provided on the respective websites to set up these tools properly on your machine.

## Project Structure

```
skeleton-wordpress/
├── public_html/                 # WordPress installation
│   └── wp-content/
│       └── themes/
│           └── base-theme/      # Your custom theme
│               ├── assets/      # Compiled assets (auto-generated)
│               │   ├── css/
│               │   └── js/
│               ├── library/     # PHP utilities
│               ├── partials/    # Template parts
│               ├── functions.php
│               ├── style.css
│               └── index.php
├── src/                        # Source files for compilation
│   ├── css/
│   │   └── styles.css          # Main Tailwind CSS file
│   └── js/
│       └── main.js             # Main JavaScript file
├── docker-compose.yml          # Docker configuration
├── vite.config.js              # Vite build configuration
└── package.json                # Node.js dependencies and scripts
```

## Getting Started
### Setting Up the Project
#### Clone the repository:
```bash
git clone https://github.com/Cristian-Blanco/wordpress-theme-skeleton-docker.git
cd wordpress-theme-skeleton
```

#### Run Docker Compose:
Start the Docker containers:
```bash
docker-compose up
```
If you prefer to run the containers in the background (detached mode), use:
```bash
docker-compose up -d
```
This command will build and run the Docker containers, setting up the WordPress environment with the specified theme.

#### Access WordPress

Open your browser and navigate to http://localhost:8020 to access your WordPress site.

### Running the Project

To stop the Docker containers, run:

```bash
docker-compose down
```

### Frontend Development with Vite and Tailwind CSS

This project uses **Vite** as the build tool and **Tailwind CSS** for styling. The build system compiles assets from the `src` directory to the theme's `assets` directory.

#### Install npm dependencies
To install necessary npm packages, run:
```bash
npm install
```

#### Available Scripts

##### Production Build
To build the theme assets for production:
```bash
npm run build
```

##### Development Mode (Recommended)
For development with automatic rebuilding when you save files:
```bash
npm run watch
```
This command will:
- Watch for changes in your PHP files (for Tailwind classes)
- Automatically recompile CSS when changes are detected
- Keep running until you stop it with `Ctrl+C`

##### Development Server
To run Vite development server:
```bash
npm run dev
```

##### Code Linting
To run ESLint on your JavaScript files:
```bash
npm run lint
```

#### Workflow for Development

1. **Start Docker containers:**
   ```bash
   docker-compose up -d
   ```

2. **Start the build watcher:**
   ```bash
   npm run watch
   ```

3. **Develop your theme:**
   - Edit PHP files in `public_html/wp-content/themes/base-theme/`
   - Use Tailwind CSS classes in your templates
   - CSS will automatically recompile when you save files
   - Refresh your browser to see changes

4. **Access your site:**
   - WordPress: http://localhost:8020
   - WordPress Admin: http://localhost:8020/wp-admin

## Configuration

### Tailwind CSS Configuration
The project uses Tailwind CSS v4 with the new CSS-first configuration. The main CSS file is located at `src/css/styles.css` and includes:

```css
@import "tailwindcss";
@source "../../public_html/wp-content/themes/base-theme/**/*.php";
@source "../../src/**/*.{js,html}";
```

The `@source` directives tell Tailwind where to look for classes to include in the final CSS build.

### Vite Configuration
The build process is configured in `vite.config.js`. Key settings:

- **Input files:** `src/css/styles.css` and `src/js/main.js`
- **Output directory:** `public_html/wp-content/themes/base-theme/assets/`
- **CSS output:** `assets/css/styles.css`
- **JS output:** `assets/js/main.js`

### Updating Theme Names

If you change the theme name, make sure to update the following:

- **vite.config.js** - Update the output paths to point to your new theme directory
- **docker-compose.yml** - Update the volumes to point to the correct theme directory
- **src/css/styles.css** - Update the `@source` path to scan your new theme directory

## Troubleshooting

### Tailwind Classes Not Working
If Tailwind classes aren't being applied:

1. Make sure `npm run watch` is running
2. Check that your PHP files are in the correct directory (`public_html/wp-content/themes/base-theme/`)
3. Verify the CSS file is being loaded in WordPress (check `library/assets.php`)

### WordPress Theme Not Appearing
If your theme doesn't appear in WordPress admin:

1. Ensure all required files exist: `style.css`, `index.php`, `functions.php`
2. Check the theme is in the correct directory
3. Restart Docker containers: `docker-compose restart`