# Documentación de pruebas automáticas

## Requisitos
- PHP 8.3 o superior.
- Composer.
- Laravel instalado.

## Instalación

Desde la carpeta ecommerce, ejecutar:

    composer install

Crear el archivo de entorno:

    Copy-Item .env.example .env
    php artisan key:generate

## Ejecutar las pruebas

    php artisan test

## Configuración de pruebas

Las pruebas utilizan SQLite en memoria, configurado en phpunit.xml.
Esto permite ejecutar las pruebas sin modificar la base de datos de desarrollo.

## Pruebas de acceso y seguridad

En PipelineTest.php se verifican siete escenarios:

1. Un visitante no puede acceder al dashboard.
2. Un cliente puede acceder a su propio dashboard.
3. Un cliente no puede acceder al dashboard del administrador.
4. Un gerente no puede acceder al dashboard del cliente.
5. Un visitante no puede acceder a productos, categorías y ventas.
6. Un gerente puede acceder a su propio dashboard.
7. Un administrador puede acceder a su propio dashboard.

## Pruebas funcionales

EcommerceTest.php verifica autenticación, permisos por rol, catálogo,
categorías, compras, inventario, ventas y ejecución repetida de seeders.

## Resultado obtenido

La última ejecución completa reportó 20 pruebas aprobadas y 74 aserciones correctas.
