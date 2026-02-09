# Employee-Management-Web-App

Aplicación web de gestión de empleados construida con **Laravel**, **Inertia.js** y **Vue.js**.

---

## 🔹 Requisitos

- PHP >= 8.1  
- Composer  
- Node.js >= 18  
- npm  
- MariaDB 

---

## 🔹 Configuración del proyecto

1. **Clonar el repositorio**

```bash
git clone https://github.com/AvatarAxel/Employee-Management-Web-App.git
cd Employee-Management-Web-App
````

2. **Instalar dependencias de Laravel**

```bash
composer install
```

3. **Instalar dependencias de Node/Vue**

```bash
npm install
# o
yarn install
```

4. **Configurar el archivo `.env`**

Copia el `.env.example` a `.env`:

```bash
cp .env.example .env
```

Edita el archivo `.env` para conectar tu app a **MariaDB**, NOTA: Aunque se menciona mysql es completame compatible con MariaDB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=employee_user
DB_PASSWORD=miPasswordSeguro123
```

5. **Generar la clave de la aplicación**

```bash
php artisan key:generate
```
---

## 🔹 Migraciones

El fresh no es necesario si es la primera vez que se ejecuta la migración

```bash
php artisan migrate:fresh
```
---

## 🔹 Ejecutar la aplicación

1. **Compilar assets de Vue**

```bash
npm run dev
# o
yarn dev
```

2. **Levantar el servidor de Laravel en desarrollo**

```bash
composer run dev
```

Estará disponible en: `http://127.0.0.1:8000`
Si ese puerto esta ocupado en automatico se asignara otro y se mostrara en terminal

### NOTA IMPORTANTE

Las credenciales mostradas son un ejemplo, se tienen que crear unas nuevas desde el gestor de base de datos de MariaDB e ingresarlas en el .env
____

Made with ❤️ and lots of coffee by a AvatarAxel