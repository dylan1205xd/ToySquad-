-- Catálogo inicial de FIGURAS de colección (categorías, franquicias, personajes, productos e imágenes).
-- Importar en phpMyAdmin con la base `toysquad` ya creada. INSERT IGNORE: se puede ejecutar varias veces.
-- Requiere que exista el usuario id 1 (administrador), que es el vendedor de los productos.
USE `toysquad`;
SET NAMES utf8mb4;

INSERT IGNORE INTO categorias (id_categoria, nombre, descripcion, estado) VALUES
  (1, 'Figuras de acción',    'Figuras articuladas en su empaque original', 1),
  (2, 'Estatuas y dioramas',  'Piezas de exhibición para coleccionistas',   1),
  (3, 'Ediciones especiales', 'Ediciones limitadas y exclusivas',           1);

INSERT IGNORE INTO franquicias (id_franquicia, nombre, descripcion, estado) VALUES
  (1, 'Marvel',      'Universo de superhéroes Marvel', 1),
  (2, 'DC Comics',   'Universo de superhéroes DC',     1),
  (3, 'Dragon Ball', 'Anime Dragon Ball',              1),
  (4, 'Naruto',      'Anime Naruto',                   1),
  (5, 'Star Wars',   'Saga Star Wars',                 1);

INSERT IGNORE INTO personajes (id_personaje, id_franquicia, nombre, estado) VALUES
  (1, 1, 'Iron Man', 1), (2, 1, 'Thanos', 1), (3, 1, 'Spider-Man', 1), (4, 1, 'Doctor Doom', 1),
  (5, 2, 'Batman', 1),   (6, 2, 'Joker', 1),  (7, 2, 'Superman', 1),
  (8, 3, 'Goku', 1),
  (9, 4, 'Naruto Uzumaki', 1),
  (10, 5, 'Darth Vader', 1);

INSERT IGNORE INTO productos
  (id_producto, id_usuario_vendedor, id_categoria, id_franquicia, id_personaje, nombre, descripcion, precio, stock, condicion, rareza, marca_fabricante, permite_intercambio, estado) VALUES
  ( 1, 1, 1, 1,  1, 'Iron Man Mark 85 · Titan Hero',        'Figura de 30 cm con la armadura Mark 85 de Endgame. Brazos y piernas articulados.',        159900, 10, 'nuevo',   'Común',      'Hasbro',   1, 1),
  ( 2, 1, 1, 1,  2, 'Thanos · Infinity War',                'Figura Titan Hero de Thanos con guantelete. Ideal para exhibición.',                         199900,  6, 'nuevo',   'Poco común', 'Hasbro',   0, 1),
  ( 3, 1, 1, 1,  3, 'Spider-Man Traje Simbionte',           'Marvel Legends retro con tarjeta clásica de los 90 y accesorios de telaraña.',               139900,  8, 'sellado', 'Poco común', 'Hasbro',   1, 1),
  ( 4, 1, 1, 1,  4, 'Doctor Doom · Marvel Legends',         'Figura coleccionable de 15 cm del villano más temido de Marvel. Incluye accesorios.',         179900,  3, 'nuevo',   'Rara',       'Hasbro',   0, 1),
  ( 5, 1, 1, 2,  5, 'Batman · DC Multiverse',               'Batman de 18 cm con piezas para armar a Bane. Más de 22 puntos de articulación.',            139900, 12, 'nuevo',   'Común',      'McFarlane', 1, 1),
  ( 6, 1, 1, 2,  6, 'The Joker · DC Multiverse',            'El Joker en su empaque original, con bastón y accesorios intercambiables.',                  149900,  5, 'nuevo',   'Poco común', 'McFarlane', 0, 1),
  ( 7, 1, 1, 2,  7, 'Superman y Krypto · Deluxe',           'Edición Deluxe Theatrical con cabezas intercambiables y Krypto incluido.',                   159900,  4, 'sellado', 'Rara',       'McFarlane', 1, 1),
  ( 8, 1, 2, 3,  8, 'Goku Super Saiyan · Estatua',          'Estatua de exhibición de Goku en pose de combate, con acabado de pintura detallado.',        289900,  2, 'nuevo',   'Rara',       'Banpresto', 0, 1),
  ( 9, 1, 2, 4,  9, 'Naruto Uzumaki · Estatua',             'Naruto en pose sentada con traje naranja. Pieza de exhibición para tu repisa.',              249900,  7, 'nuevo',   'Poco común', 'Banpresto', 1, 1),
  (10, 1, 3, 5, 10, 'Darth Vader · Edición Oscura',         'Busto coleccionable de Darth Vader con detalle de casco y capa. Edición especial.',          319900,  3, 'sellado', 'Muy rara',   'Hot Toys',  0, 1);

INSERT IGNORE INTO producto_imagenes (id_imagen, id_producto, url_imagen, principal, orden) VALUES
  ( 1,  1, 'img/products/ironman.jpg',   1, 0),
  ( 2,  2, 'img/products/thanos.jpg',    1, 0),
  ( 3,  3, 'img/products/spiderman.jpg', 1, 0),
  ( 4,  4, 'img/products/doom.webp',     1, 0),
  ( 5,  5, 'img/products/batman.jpg',    1, 0),
  ( 6,  6, 'img/products/joker.jpg',     1, 0),
  ( 7,  7, 'img/products/superman.jpg',  1, 0),
  ( 8,  8, 'img/products/goku.jpg',      1, 0),
  ( 9,  9, 'img/products/naruto.jpg',    1, 0),
  (10, 10, 'img/products/vader.jpg',     1, 0);
