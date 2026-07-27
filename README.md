# 🛒 Tienda Online Multitenant (SaaS) - Laravel

[![Laravel Version](https://img.shields.io/badge/Laravel-v10.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.2-777BB4?style=flat&logo=php)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Una solución moderna de comercio electrónico basada en el modelo **Software as a Service (SaaS)** utilizando arquitectura multitenant. Esta plataforma permite crear, gestionar y escalar tiendas virtuales de manera dinámica, aislando de forma segura la información y configuraciones de cada negocio.

---

## 🚀 Características Principales

- **Arquitectura SaaS (Multitenancy):** Aislamiento lógico de base de datos y configuraciones por cada tienda registrada.
- **Gestor de Catálogo Completo:** Creación de productos, control de stock, gestión de categorías, marcas y variantes (tallas, colores).
- **Carrito de Compras Optimizado:** Experiencia de usuario rápida e intuitiva utilizando tecnologías dinámicas en el frontend.
- **Checkout & Pasarela de Pagos:** Flujo integrado listo para incorporar pasarelas de pago populares (como Culqi o Yape/Plin por QR).
- **Panel de Administración (Backoffice):** Dashboard intuitivo para que el dueño del negocio controle las ventas, pedidos e inventario en tiempo real.
- **Diseño Responsivo:** Completamente optimizado para dispositivos móviles y tablets.

---

## 🛠️ Stack Tecnológico

- **Backend:** PHP (v8.2+) / Framework Laravel (v10.x)
- **Frontend:** Blade Templates, JavaScript (jQuery / AJAX), Tailwind CSS / Bootstrap
- **Base de Datos:** MySQL / SQL Server (Optimizado para consultas relacionales complejas)
- **Control de Versiones:** Git & GitHub

---

## 📸 Capturas de Pantalla

|                             Vista del Catálogo (Cliente)                              |                                   Dashboard (Vendedor)                                   |
| :-----------------------------------------------------------------------------------: | :--------------------------------------------------------------------------------------: |
| <img src="./screenshots/skaclacloud_catologo_cliente.jpg" alt="Catálogo" width="500"> | <img src="./screenshots/skaclacloud_dashboard_vendedor.jpg" alt="Dashboard" width="500"> |

|                            Carrito de Compras (Cliente)                             |                                 Panel de Administración (Vendedor)                                  |
| :---------------------------------------------------------------------------------: | :-------------------------------------------------------------------------------------------------: |
| <img src="./screenshots/skaclacloud_Carrito_cliente.jpg" alt="Carrito" width="500"> | <img src="./screenshots/skaclacloud_administracionn_vendedor.jpg" alt="Administracion" width="500"> |

|                                 Checkout (Cliente)                                  |                                 Configuración Tienda (Vendedor)                                  |
| :---------------------------------------------------------------------------------: | :----------------------------------------------------------------------------------------------: |
| <img src="./screenshots/skaclacloud_compra_cliente.jpg" alt="Checkout" width="500"> | <img src="./screenshots/skaclacloud_configuracion_vendedor.jpg" alt="Configuracion" width="500"> |

---

## ⚙️ Instalación y Configuración Local

Sigue estos pasos para levantar el entorno de desarrollo en tu máquina local:

### 1. Clonar el repositorio

```bash
git clone [https://github.com/jlagunaga/tienda-saas-laravel.git](https://github.com/jlagunaga/tienda-saas-laravel.git)
cd tienda-saas-laravel
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el archivo de entorno

Duplica el archivo de ejemplo y configura tus credenciales de base de datos:

```bash
cp .env.example .env
```

Abre el archivo .env y edita las siguientes líneas según tu servidor local (MySQL o SQL Server):

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_bd
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Correr las migraciones y seeders (Datos de prueba)

```bash
php artisan migrate --seed
```

### 6. Levantar el servidor de desarrollo

```bash
php artisan serve
```

La aplicación estará disponible en: http://127.0.0.1:8000

---

## 🌐 Demo en Vivo (Live Preview)

Puedes probar la aplicación en tiempo real a través del demostrador activo:

- **URL de la Tienda:** [https://skalacloud.me/s/runners-pace-shop](https://skalacloud.me/s/runners-pace-shop)
- **Acceso al Panel de Gestión (Rol Vendedor / Tienda):**
    - **Usuario:** `jtest@test.com`
    - **Contraseña:** `12345678`

> 💡 **Nota sobre el entorno de prueba:** Con estas credenciales podrás probar el módulo completo de administración de tienda (_Backoffice_): creación de categorías, gestión de catálogo de productos, control de stock y procesamiento de órdenes de compra.

---

## 📌 **Nota:**

Por motivos de seguridad y para mantener la integridad de la demostración, la base de datos de este entorno de prueba se restaura automáticamente a su estado original cada 24 horas.

---

### 📈 Próximas Mejoras (Roadmap)

- [ ] Integración API REST para conectar con aplicaciones móviles.
- [ ] Implementación de colas de trabajo (Queues/Jobs) para envío de correos automáticos post-compra.
- [ ] Optimización de reportes de venta mediante consultas avanzadas SQL.

### ✉️ Contacto

Desarrollado por Joseph Laguna Gamboa

- [LinkedIn](https://www.linkedin.com/in/joseph-hassan-laguna-gamboa-739539155)
- [Correo electrónico](mailto:[hass2017@gmail.com])
