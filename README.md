# Cronómetro — PHP MVC

Cronómetro web con funcionalidad de vueltas (laps), pausa, reanudación y reinicio, todo en tiempo real desde el navegador.

## Características

- Inicio, pausa y reanudación del cronómetro
- Registro de vueltas con tiempos parciales y acumulados
- Reinicio completo con un clic
- Precisión centesimal (hh:mm:ss.cc)

## Stack

- PHP 8.x (sin frameworks)
- Arquitectura MVC
- Bootstrap 5.3 + Bootstrap Icons (CDN)
- JavaScript (setInterval nativo)

---

## Requisitos

### PHP 8.x

#### Windows
1. Descarga [XAMPP](https://www.apachefriends.org/) o [PHP standalone](https://windows.php.net/download/)
2. Con XAMPP: inicia el panel de control y activa Apache
3. Con PHP standalone: agrégalo al `PATH` del sistema

#### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install php8.3 -y
php --version
```

#### macOS
```bash
brew install php
php --version
```

---

## Instalación y ejecución

```bash
# 1. Clona el repositorio
git clone https://github.com/juli366/php-mvc-cronometro.git
cd php-mvc-cronometro

# 2. Inicia el servidor de desarrollo
php -S localhost:8003

# 3. Abre en el navegador
# http://localhost:8003
```

> **Nota:** Esta aplicación no requiere base de datos.

## Estructura del proyecto

```
php-mvc-cronometro/
├── index.php                    # Front controller / router
├── controllers/
│   └── CronometroController.php
├── models/
│   └── CronometroModel.php
└── views/
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    └── cronometro/
        └── index.php
```
