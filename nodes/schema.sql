CREATE TABLE IF NOT EXISTS producto (
  Id_producto int(10) NOT NULL,
  Nombre varchar(30) NOT NULL DEFAULT '',
  unidad_medida enum('Kg','g','lb','u','Docena','Media docena','L','ml','Caja','Bolsa','Saco','Canastilla','Bulto','Mazo','Bandeja') NOT NULL DEFAULT 'u',
  Descripcion varchar(30) NOT NULL DEFAULT '',
  Precio_venta decimal(10,2) NOT NULL DEFAULT 0.00,
  Precio_costo decimal(10,2) NOT NULL DEFAULT 0.00,
  Id_categoria int(10) NOT NULL DEFAULT 0,
  CantidadDisponible int(10) NOT NULL,
  proveedor varchar(40) NOT NULL,
  PRIMARY KEY (Id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
