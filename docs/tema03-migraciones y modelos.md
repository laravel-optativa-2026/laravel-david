# Tema 03: Migraciones y Modelos en Laravel

| | |
|---|---|
| **Fecha de inicio** | 11/12/2026 |
| **Fecha de fin** | 11/12/2026 |
| **Tiempo dedicado** | 3 horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema

El objetivo de este tema ha sido aprender a crear y modificar tablas en Laravel mediante migraciones y trabajar con modelos para gestionar los datos de la base de datos.

He aprendido a crear una tabla desde cero, añadir nuevos campos mediante otra migración y configurar un modelo de Eloquent para trabajar con una clave primaria personalizada.

También he comprobado que el modelo funciona correctamente insertando un empleado de prueba en la base de datos.

---

## 2. 🛠️ Desarrollo paso a paso



### 2.1  Creación de la migración employees

Primero he creado una migración para generar la tabla `employees`, donde se almacenan los datos de los empleados.

Para ello he utilizado el comando `make:migration`, que crea un archivo de migración dentro de `database/migrations/`.

**Comando utilizado:**

```bash
php artisan make:migration create_employees_table
```

Después he modificado el archivo generado para definir los campos de la tabla.

**Archivo: `database/migrations/2026_12_11_110917_create_employees_table.php`**

```php
public function up(): void
{
    Schema::create('employees', function (Blueprint $table) {
        $table->integer('emp_id')->primary();
        $table->string('emp_firstname', 100);
        $table->string('emp_lastname', 100);
        $table->date('emp_birth_date');
        $table->date('emp_hire_date');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('employees');
}
```

He utilizado `integer('emp_id')->primary()` para establecer el identificador del empleado como clave primaria, sin que se genere automáticamente.

También he añadido `timestamps()` para guardar las fechas de creación y modificación de cada registro.

![Migración employees](img/tema03/img1.png)



### 2.2 Añadir el campo salary a employees

Después he creado una segunda migración para modificar la tabla `employees` y añadir el campo `salary`, que almacena el salario de cada empleado.

He utilizado `Schema::table()` porque la tabla ya estaba creada y solamente necesitaba añadir una nueva columna.

**Comando utilizado:**

```bash
php artisan make:migration add_salary_to_employees_table
```

**Archivo: `database/migrations/2026_12_11_112301_add_salary_to_employees_table.php`**

```php
public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->float('salary')->after('emp_hire_date');
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn('salary');
    });
}
```

He utilizado `after('emp_hire_date')` para colocar el campo `salary` después de la fecha de contratación.

En el método `down()` he añadido `dropColumn()` para eliminar el campo si se revierte la migración.

![Migración del campo salary](img/tema03/img2.png)



### 2.3. Ejecutar las migraciones

Una vez creadas las dos migraciones, las he ejecutado para que Laravel aplicara los cambios en la base de datos.

**Comando utilizado:**

```bash
php artisan migrate
```

Para comprobar que las migraciones se habían ejecutado correctamente, he utilizado:

```bash
php artisan migrate:status
```

En el resultado he comprobado que las dos migraciones aparecen como `Ran`:

- `2026_12_11_110917_create_employees_table`
- `2026_12_11_112301_add_salary_to_employees_table`

Esto significa que ambas migraciones se han ejecutado correctamente.

![Estado de las migraciones](img/tema03/img3.png)


### 2.4. Creación del modelo Employee

A continuación he creado el modelo `Employee`, que permite trabajar con los registros de la tabla `employees` utilizando Eloquent.

**Comando utilizado:**

```bash
php artisan make:model Employee
```

Después he configurado el modelo para indicar que utiliza una tabla y una clave primaria personalizadas.

**Archivo: `app/Models/Employee.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $primaryKey = 'emp_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary'
    ];
}
```

He utilizado las siguientes propiedades:

- `$table` para indicar el nombre de la tabla.
- `$primaryKey` para establecer `emp_id` como clave primaria.
- `$incrementing = false` porque el identificador no se genera automáticamente.
- `$keyType = 'int'` para indicar que la clave primaria es de tipo entero.
- `$fillable` para indicar los campos que se pueden asignar de forma masiva.

![Modelo Employee](img/tema03/img4.png)



### 2.5. Insertar un empleado de prueba

Para comprobar que el modelo funcionaba correctamente, he creado una ruta temporal llamada `/crear-empleado` dentro de `routes/web.php`.

Primero he importado el modelo `Employee` para poder utilizarlo en el archivo de rutas.

**Import utilizado:**

```php
use App\Models\Employee;
```

Después he creado una ruta que genera un empleado, asigna sus datos y utiliza `save()` para guardarlo en la base de datos.

**Código añadido en `routes/web.php`:**

```php
Route::get('/crear-empleado', function () {
    $employee = new Employee();

    $employee->emp_id = 1;
    $employee->emp_firstname = 'David';
    $employee->emp_lastname = 'Pascual';
    $employee->emp_birth_date = '2006-05-15';
    $employee->emp_hire_date = '2026-12-11';
    $employee->salary = 1800.50;

    $employee->save();

    return 'Empleado creado correctamente';
});
```

Al acceder a `http://localhost:8080/crear-empleado`, Laravel ejecuta la ruta y guarda el empleado.

El resultado ha sido correcto y aparece el mensaje de confirmación.

![Empleado creado correctamente](img/tema03/img5.png)


### 2.6. Comprobación de la tabla employees

Finalmente he comprobado que la tabla `employees` contiene todos los campos definidos en las migraciones.

Para ello he utilizado la siguiente consulta SQL:

```sql
DESCRIBE employees;
```

He comprobado que aparecen los campos:

- `emp_id`
- `emp_firstname`
- `emp_lastname`
- `emp_birth_date`
- `emp_hire_date`
- `salary`
- `created_at`
- `updated_at`

![Estructura de la tabla employees](img/tema03/img6.png)

También he comprobado que el empleado se había insertado correctamente mediante:

```sql
SELECT * FROM employees;
```

En el resultado aparece el registro de David Pascual con sus datos y su salario.

![Empleado David Pascual en la base de datos](img/tema03/07-registro-empleado.png)


---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan make:migration create_employees_table` | Crear la migración de la tabla employees. |
| `php artisan make:migration add_salary_to_employees_table` | Crear una migración para añadir el campo salary. |
| `php artisan migrate` | Ejecutar las migraciones pendientes. |
| `php artisan migrate:status` | Consultar el estado de las migraciones. |
| `php artisan make:model Employee` | Crear el modelo Employee. |


**Consultas SQL utilizadas:**

| Consulta | Para qué sirve |
|---------|----------------|
| `DESCRIBE employees;` | Consultar los campos y tipos de datos de la tabla. |
| `SELECT * FROM employees;` | Consultar los registros almacenados. |


---

## 4. 🐞 Problemas encontrados y soluciones



## 5. ✅ Resultado final

Al terminar la práctica he conseguido crear la tabla `employees` mediante una migración, añadir el campo `salary` mediante una segunda migración y configurar el modelo `Employee`.

También he comprobado que las dos migraciones se han ejecutado correctamente y que el modelo permite insertar registros en la base de datos.

Finalmente he conseguido insertar el empleado David Pascual y comprobar que sus datos aparecen correctamente en la tabla `employees`.

![Resultado final del tema](img/tema03/img7.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido a crear y modificar tablas mediante migraciones, ejecutar y comprobar su estado, crear modelos de Eloquent y configurar propiedades como `$table`, `$primaryKey`, `$incrementing`, `$keyType` y `$fillable`. También he aprendido a insertar registros utilizando `save()`.

- **Qué me ha costado más:** Lo que más me ha costado ha sido configurar correctamente el modelo `Employee` debido a que la tabla utiliza una clave primaria personalizada. También he tenido un problema al olvidar importar el modelo en `routes/web.php`.

- **Qué haría diferente / dudas pendientes:** Tendría más cuidado al importar los modelos en los archivos donde los utilice y comprobaría las migraciones y la estructura de las tablas antes de continuar con los siguientes apartados.
