# ToySquad · tienda de figuras (PHP + POO + MySQL)

## Instalación (XAMPP)
1. Copia la carpeta a `C:\xampp\htdocs\ToySquad` y enciende Apache y MySQL.
2. phpMyAdmin -> importa `database/TOYSQUAD.sql` (crea la base `toysquad`).
3. Importa `database/00_reparar_acceso.sql` (deja activos los roles y las cuentas de prueba).
4. Importa `database/03_catalogo_figuras.sql` (categorías, franquicias, 10 figuras de ejemplo con imagen).
5. Importa `database/05_metodos_pago_demo.sql` (métodos de pago de PRUEBA: tarjeta, PSE, Nequi, contra entrega).
5b. (Opcional) Importa `database/06_pedidos_demo.sql` para ver los reportes con pedidos de ejemplo.
5c. Copia `config/database.example.php` como `config/database.php` y ajusta usuario/clave de MySQL. Prueba: `public/index.php?r=diagnostico`.
6. Abre `http://localhost/ToySquad/` — si tu carpeta se llama distinto, usa ese nombre.

## Cuentas (contraseña `ToySquad#2026`)
- ADMINISTRADOR: `admin@toysquad.com` o `admin` -> panel con alta/edición de productos.
- COMPRADOR: `cliente@toysquad.com` o `cliente` -> tienda.

## Roles (ADMINISTRADOR y COMPRADOR)
Se guardan en las tablas `roles` y `usuario_roles`. Al ingresar eliges «Comprador» o «Administrador»; la cuenta debe tener ese rol en la base de datos.
El administrador puede cambiar el rol de cualquier usuario en el panel (sección «Usuarios y roles»). El registro público crea siempre COMPRADOR.
El antiguo rol CLIENTE se renombra solo a COMPRADOR (o con `database/04_roles_administrador_comprador.sql`).

El rol sale de `usuario_roles` + `roles` al iniciar sesión y se valida en el servidor en cada ruta
(`AuthMiddleware`). El cliente no puede abrir el panel ni llamar a `product.*`; el administrador ve la tienda y el panel.

## POO
Core: `Database` (Singleton), `SessionManager`, `Csrf`, `AuthMiddleware`, `ImageUploader`.
Models: `BaseModel` (abstracta) <- `ProductModel`; `CatalogModel`, `AuthModel`, `DashboardModel`.
Controllers: `Controller` (base) <- `AuthController`, `DashboardController`, `ProductController`.

## Productos (solo administrador)
Crear / editar / activar-desactivar (borrado lógico) desde el panel. Imagen: archivo (JPG/PNG/WEBP/GIF, 3 MB)
o URL; se guarda en `public/assets/uploads/`. Precios, stock, categoría, franquicia y personaje se validan en el servidor.


## Pagos de prueba (sin pasarela)
Flujo del comprador: catálogo -> carrito (`?r=cart`) -> pagar (`?r=checkout`) -> mis pedidos (`?r=orders`).
**No se cobra nada ni se guardan datos de tarjeta**; todo es una simulación.
- Tarjeta crédito/débito: `4242 4242 4242 4242` aprueba · `4000 0000 0000 0002` rechaza · `...9995` fondos insuficientes (fecha futura y CVV cualquiera).
- PSE: banco de prueba; el «Banco que rechaza» devuelve rechazo. Nequi: celular de 10 dígitos, si termina en `0000` rechaza.
- Contra entrega: el pedido queda `pendiente` y el pago `pendiente`.
- Aprobado -> pedido `pagado` y baja el stock. Rechazado -> pedido `cancelado`, el carrito se conserva para reintentar.
El administrador activa/desactiva y agrega métodos en el panel (sección «Métodos de pago»).

## Reportes (solo administrador) — `?r=report`
Filtro por fechas; resumen (ventas confirmadas, pedidos, ticket promedio, por cobrar), ventas por día, ventas por pedido,
productos más vendidos, métodos de pago e inventario. Cada reporte se exporta a **CSV** (abre en Excel con tildes) y la
pantalla se puede **imprimir / guardar como PDF** desde el navegador.

## POO (añadido)
`PaymentProcessor` (interfaz) <- `AbstractDemoProcessor` (abstracta) <- `CardDemoProcessor`, `PseDemoProcessor`, `WalletDemoProcessor`,
`CashOnDeliveryProcessor`, `GenericDemoProcessor`; `PaymentProcessorFactory` elige la clase; `PaymentResult` es un objeto inmutable.
`OrderModel`, `PaymentMethodModel` extienden `BaseModel`; `ReportModel`, `CartService`; controladores `Cart`, `Checkout`, `Order`, `Report`, `PaymentMethod`.
