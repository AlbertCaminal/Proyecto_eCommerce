# Panel de administración

## Acceso

- URL: **http://localhost/eCommerce/admin/**
- Usuario: **admin**
- Contraseña: **admin123**

## Configuración inicial

1. **Base de datos**: Ejecuta el schema SQL si aún no lo has hecho:
   ```bash
   mysql -u root < sql/schema.sql
   ```

2. **Usuario admin**: Si el login no funciona, ejecuta:
   ```bash
   php admin/setup_admin.php
   ```
   O con ruta completa: `C:\xampp\php\php.exe admin/setup_admin.php`

## Funcionalidades

- **Dashboard**: Resumen de pedidos e ingresos
- **Pedidos**: Listado de todas las comandas
- **Informes**: Gráficos de ventas por mes
- **Usuarios**: Gestión de usuarios administradores
- **Facturas**: Descarga PDF desde cada pedido (enlace "Factura")

## Requisitos

- MySQL en ejecución (XAMPP)
- Base de datos `ecommerce` creada
- Las comandas se guardan automáticamente cuando un cliente completa el pago con Stripe
