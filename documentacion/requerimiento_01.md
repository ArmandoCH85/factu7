De acuerdo. Entendido. El objetivo es un desarrollo **exclusivamente para cada Tenancy (Hijo)**, que sea minimalista, funcional y que evite modificar la estructura de las tablas base existentes tanto como sea posible, aplicando los principios KISS y YAGNI.

Aquí tienes el prompt detallado, diseñado para ser entregado a un desarrollador. Se basa en la arquitectura, tablas y relaciones documentadas en los archivos que proporcionaste.

-----

### **Prompt Detallado: Implementación del Módulo de Organigrama para Tenancy**

**Objetivo del Desarrollo:** Crear un módulo de "Organización" para que cada cliente (**Tenancy**) pueda definir su propia estructura interna (áreas, sub-áreas y puestos) y asignar usuarios a dicha estructura. Este módulo debe ser puramente informativo y no debe alterar la lógica de permisos existente.

**Principios Rectores:**

  * **KISS (Keep It Simple, Stupid):** La solución debe ser la más sencilla posible. La estructura es para fines organizativos, no para gestionar permisos complejos.
  * **YAGNI (You Ain't Gonna Need It):** No se implementarán funcionalidades que no estén explícitamente solicitadas, como la herencia de permisos o flujos de aprobación.
  * **Aislamiento Total:** El desarrollo debe operar **únicamente** dentro de la base de datos y el contexto de cada **Tenancy**, sin afectar en absoluto al **Tenant (Padre)**.

-----

#### **A. Análisis de Impacto y Estrategia (Respuesta a "Revisión de Impacto")**

La implementación propuesta es de **bajo impacto** y **bajo riesgo** por las siguientes razones:

1.  **Nuevas Tablas Aisladas:** Se crearán 3 tablas nuevas y aisladas (`company_areas`, `company_sub_areas`, `company_job_positions`) que no interactúan con los flujos de facturación, inventario o contabilidad existentes.
2.  **Mínima Modificación a Tablas Base:** La única tabla base que se modificará es la tabla `users` del **Tenancy**. Se añadirá **una sola columna** (`job_position_id`) que es opcional (`nullable`). Esto no afectará a los usuarios existentes ni a la lógica de autenticación o permisos actuales.
3.  **Sin Lógica de Negocio Crítica:** Este módulo es informativo. No se mezcla con la lógica de permisos (`type`='admin'/'seller') ni con los cálculos de facturación, garantizando que no se introduzcan efectos secundarios en las operaciones críticas del sistema.

**Tiempo Estimado de Desarrollo:** Bajo-Medio. La mayor parte del trabajo se concentra en la creación de las vistas CRUD y la lógica de los selects anidados en el frontend.

-----

#### **B. Especificaciones Técnicas Detalladas (Para el Desarrollador)**

##### **Paso 1: Base de Datos (Exclusivamente en el entorno Tenancy)**

1.  **Crear Migraciones:** En la carpeta `database/migrations/tenant/`, crear los archivos para las siguientes tablas:

      * **Tabla `company_areas`**

        ```sql
        CREATE TABLE company_areas (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        );
        ```

      * **Tabla `company_sub_areas`**

        ```sql
        CREATE TABLE company_sub_areas (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            area_id INT UNSIGNED NOT NULL,
            name VARCHAR(255) NOT NULL,
            active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            FOREIGN KEY (area_id) REFERENCES company_areas(id) ON DELETE CASCADE
        );
        ```

      * **Tabla `company_job_positions`**

        ```sql
        CREATE TABLE company_job_positions (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            sub_area_id INT UNSIGNED NOT NULL,
            name VARCHAR(255) NOT NULL,
            active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            FOREIGN KEY (sub_area_id) REFERENCES company_sub_areas(id) ON DELETE CASCADE
        );
        ```

2.  **Modificar Tabla `users`:** Crear una nueva migración en `database/migrations/tenant/` para añadir la columna de asignación.

      * **Añadir a `users`**
        ```sql
        ALTER TABLE users
        ADD COLUMN job_position_id INT UNSIGNED NULL AFTER type,
        ADD FOREIGN KEY (job_position_id) REFERENCES company_job_positions(id) ON DELETE SET NULL;
        ```
        *(Usamos `ON DELETE SET NULL` para que si se elimina un puesto, los usuarios no queden inconsistentes, simplemente se desasignan).*

##### **Paso 2: Backend (Laravel - Lógica del Tenancy)**

1.  **Modelos:** Crear los siguientes modelos en `app/Models/Tenant/`. **Todos deben usar el trait `UsesTenantConnection`**.

      * `CompanyArea.php`
      * `CompanySubArea.php`
      * `CompanyJobPosition.php`

2.  **Relaciones Eloquent:**

      * **CompanyArea:** `public function sub_areas() { return $this->hasMany(CompanySubArea::class); }`
      * **CompanySubArea:** `public function area() { return $this->belongsTo(CompanyArea::class); }` y `public function job_positions() { return $this->hasMany(CompanyJobPosition::class); }`
      * **CompanyJobPosition:** `public function sub_area() { return $this->belongsTo(CompanySubArea::class); }` y `public function users() { return $this->hasMany(User::class); }`
      * **User (app/Models/Tenant/User.php):** `public function job_position() { return $this->belongsTo(CompanyJobPosition::class); }`

3.  **Controlador:** Crear `app/Http/Controllers/Tenant/OrganizationController.php`.

      * Implementar métodos para el CRUD de `CompanyArea`, `CompanySubArea`, y `CompanyJobPosition`.
      * Crear un método `getStructure()` que devuelva un JSON con toda la jerarquía anidada para poblar los `selects` del frontend de forma eficiente.

4.  **Rutas (API del Tenancy):** En `routes/web.php` (dentro del grupo de rutas del Tenancy), añadir los endpoints protegidos por el middleware `auth` y `locked.tenant`.

    ```php
    Route::prefix('organization')->group(function () {
        Route::get('structure', 'Tenant\OrganizationController@getStructure');
        Route::resource('areas', 'Tenant\OrganizationController'); // Usar un solo controlador para simplificar
        Route::resource('sub-areas', 'Tenant\OrganizationController');
        Route::resource('job-positions', 'Tenant\OrganizationController');
    });
    ```

5.  **Actualizar `UserController`:** En `app/Http/Controllers/Tenant/UserController.php`, modificar los métodos `store` y `update` para que acepten y guarden el `job_position_id`.

##### **Paso 3: Frontend (Vue.js - Interfaz del Tenancy)**

1.  **Nueva Vista de Gestión:**

      * Crear un nuevo componente Vue (`OrganizationIndex.vue`) que se mostrará en una nueva pestaña del menú lateral llamada "Organización".
      * Esta vista debe tener tres columnas o secciones: Áreas, Sub-áreas y Puestos.
      * Al hacer clic en un Área, se debe filtrar la lista de Sub-áreas. Al hacer clic en una Sub-área, se filtra la lista de Puestos.
      * Cada sección debe tener botones para "Añadir", "Editar" y "Eliminar", que abrirán modales simples para gestionar los nombres.

2.  **Modificar Vista de Usuarios:**

      * En el componente de creación/edición de usuarios (`resources/js/views/tenant/users/form.vue` o similar), añadir un `select` para "Puesto de Trabajo".
      * Para simplificar, este `select` se poblará con una lista de todos los `company_job_positions` disponibles, mostrando el nombre del puesto y, entre paréntesis, su área y sub-área (Ej: "Desarrollador Senior (Software / Code)").
      * Al guardar, el `job_position_id` seleccionado se enviará junto con el resto de los datos del usuario.

#### **C. Flujo de Usuario (Ejemplo)**

1.  Un usuario **admin** del **Tenancy** va a la nueva sección "Organización".
2.  Crea un Área: "Comercial".
3.  Selecciona "Comercial" y crea una Sub-área: "Ventas Nacionales".
4.  Selecciona "Ventas Nacionales" y crea un Puesto: "Ejecutivo de Cuentas".
5.  Luego, va a la sección "Usuarios" y edita un usuario existente.
6.  En el formulario del usuario, selecciona el nuevo "Puesto de Trabajo": "Ejecutivo de Cuentas".
7.  Guarda los cambios. El usuario queda asociado a su puesto en la estructura organizativa.

-----