# 🏗️ Halcón Web Application
### Backend en Laravel para gestión de órdenes de materiales de construcción

Proyecto académico desarrollado en el curso **Diseño de Aplicaciones Web** en la Universidad Tecmilenio.  
El sistema implementa la lógica de un gestor de órdenes para una distribuidora de materiales de construcción, cumpliendo con el **Learning Outcome 2**: modelos, relaciones, migraciones, controladores, seeders/factories y vistas mínimas.

---

## ✨ Descripción

El sistema incluye:
- **Modelos:** Role, User, Order, OrderStatusHistory, Photo (relaciones Eloquent).  
- **Migraciones:** tablas con PK, FK, índices y soft deletes.  
- **Controladores:** CRUD de usuarios y órdenes, flujo de estados, subida/restauración de fotos.  
- **Seeders/Factories:** datos deterministas para pruebas.  
- **Vistas:** Blade minimalistas (búsqueda pública, dashboard protegido, gestión de usuarios y órdenes).  
- **Adicional:** storage link y fotos de evidencia seedadas.

---

## 🛠️ Tecnologías utilizadas

- **Backend:** Laravel 7, PHP 7.2+  
- **Base de datos:** MySQL 5.7+  
- **Frontend:** Blade, Bootstrap  
- **Herramientas:** Composer, npm  
- **Seguridad:** RBAC, autenticación, soft deletes  

---

## 📐 Arquitectura

```mermaid
graph TD;
    U1["Usuario público"] --> V["Blade Views: búsqueda pública"];
    U2["Admin / Roles"] --> V["Blade Views: dashboard, usuarios, órdenes"];
    V --> C["Controladores: Public, Order, User, Home"];
    C --> M["Modelos: Role, User, Order, StatusHistory, Photo"];
    M --> DB["MySQL Database"];
    C --> ST["Storage: /storage/orders"];
```

---

## ⚙️ Instalación rápida

```bash
# Clonar repositorio
git clone https://github.com/ferogv/halcon-app.git
cd halcon-app/backend

# Instalar dependencias
composer install
npm install
npm run dev

# Configurar entorno
cp .env.example .env
php artisan key:generate
# Editar .env con credenciales DB

# Crear base de datos
mysql -u root -p -e "CREATE DATABASE halcon_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Migrar y seedear
php artisan migrate:fresh --seed

# Crear storage link
php artisan storage:link

# Servir aplicación
php artisan serve
# Abrir http://127.0.0.1:8000
```

---

## 🔑 Credenciales de prueba

- **Admin:** `admin@halcon.local` / `Password123!`  
- **Sales:** `alice.sales@halcon.local` / `Password123!`  
- **Route:** `diana.route@halcon.local` / `Password123!`  

> ⚠️ Solo para pruebas locales. No usar en producción.

---

## ✅ Checklist de aceptación

- **Público:** búsqueda de órdenes por número de factura; estado visible y foto de entrega cuando aplique.  
- **Protegido:** dashboard, CRUD de usuarios, flujo de órdenes (Ordered → In process → In route → Delivered), subida de fotos, soft delete y restauración.  
- **Archivos:** evidencia fotográfica accesible bajo `/storage/orders` tras crear el storage link.  
- **Base de datos:** roles, usuarios y órdenes seedados correctamente.

---

## 🧩 Notas de implementación

- **Relaciones Eloquent:** `Order->photos()`, `Order->statusHistory()`, `User->role()`.  
- **Migraciones:** FK, índices y `softDeletes()` para auditoría lógica.  
- **Controladores:** CRUD y manejo de ciclo de vida de órdenes, subida/restauración de fotos.  
- **Seeders:** datos deterministas para reproducibilidad en evaluación.

---

## 🛠️ Troubleshooting

- **Redirección tras login:** configurar `/home` o `LoginController::$redirectTo = '/dashboard'`.  
- **Seeders no cargan:** ejecutar `composer dump-autoload` y revisar mapeo PSR-4.  
- **Compatibilidad MySQL < 5.7:** convertir columnas `json` a `text` y ajustar casts.  
- **Bloqueos por OneDrive:** pausar sincronización durante `composer`, migraciones y uploads.

---

## 👨‍💻 Autor

**Fernando Gorostieta Vargas**  
Proyecto académico — Universidad Tecmilenio, Cancún, México  

---

## 📄 Licencia

MIT
