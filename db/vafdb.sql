 
--el nombre del director es robert semekis
-- TEXT Ideal para contenido largo de texto
-- Almacenará algo como 'uploads/producto_45.jpg'



                    --corregir los nombres de las tablas en la base


                    

CREATE TABLE peliculas (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nombre_pelicula VARCHAR(255) NOT NULL,
    nombre_director VARCHAR(100) NOT NULL,
    foto_peli VARCHAR(500), 
    sinapsis_peli TEXT,
    PRIMARY KEY (id)
);

INSERT INTO peliculas (id, nombre_pelicula, nombre_director, foto_peli, sinapsis_peli) VALUES

(1, 'volver al futuro 1','Robert Semekis', 'vaf1_afiche.jpg','protagonista pincipal, ayudante del doctor Emmet Brown diseñador del auto que viaja por el tiempo, y debe lograr que se besen sus padres en el baile escolar, distanciados por un error de suyo, para que puedan nacer sus hermanos y el.' ), 

(2, 'volver al futuro 2','Robert Semekis', 'vaf2_afiche.jpg','protagonista pincipal, ayudante del doctor Emmet Brown diseñador del auto que viaja por el tiempo, y debe lograr que se besen sus padres en el baile escolar, distanciados por un error de suyo, para que puedan nacer sus hermanos y el.' ), 

(3, 'volver al futuro 3','Robert Semekis', 'vaf3_afiche.jpg','protagonista pincipal, ayudante del doctor Emmet Brown diseñador del auto que viaja por el tiempo, y debe lograr que se besen sus padres en el baile escolar, distanciados por un error de suyo, para que puedan nacer sus hermanos y el.' );

CREATE TABLE personajes (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nombre_actor VARCHAR(255) NOT NULL,
    nombre_personaje varchar(255) not null,
    nombre_peli VARCHAR(100) NOT NULL,
    ruta_imagen VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)); 

 INSERT INTO personajes (id, nombre_actor,nombre_personaje, nombre_peli, ruta_imagen) VALUES
 (1,'Michael j.Fox','Marty McFly','volver al futuro 1', 'vafprota1.jpg'),
 (2,'Christopher Lloyd','Doc Brown', 'volver al futuro 1', 'vafprota2.jpg'),
 (3,'Crispin Glover','George McFly', 'volver al futuro 1', 'vafprota3.jpg'),
 (4,'Lea Thompson','Lorraine Baines', 'volver al futuro 1', 'vafprota4.jpg'),
 (5,'Michael j.Fox','Biff Tannen', 'volver al futuro 1', 'vafprota5.jpg'),
 (6,'Melora Hardin','Jennifer Parker','volver al futuro 1', 'vafprota6t.jpg');
 
 CREATE TABLE creditos (
    id int(11) NOT NULL AUTO_INCREMENT,
    nombre_equipo  VARCHAR(255) NOT NULL,
    nombre_desarrollador VARCHAR(255),
    fecha_nacimiento VARCHAR(255),
    dir_mail VARCHAR(255),
    ruta_imagen VARCHAR(255),
    PRIMARY KEY (id)
 );

 INSERT INTO creditos (id, nombre_equipo, nombre_desarrollador, fecha_nacimiento, dir_mail, ruta_imagen) VALUES
 (1, 'RETROGAMERS', 'Paula Quipildor','31-1-1991','paula@algo','ashoka.webp'),
 (2, 'RETROGAMERS', 'Claudia Rios','31-1-1991','claudia@algo','leia.webp'),
 (3, 'RETROGAMERS', 'Angel Gugliuzzo','17-11-1970','angelgugliuzzo@gmail.com','andor.webp');




 CREATE TABLE vehiculos (
    id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY (id),
    foto VARCHAR(255),
     PRIMARY KEY (id));

 INSERT INTO vehiculos (id, foto) VALUES
 (1, 'coche1.jpg'),
 (2, 'coche2.jpg'),
 (3, 'vaf_auto1.jpg'),
 (4, 'vaf_auto2.jpg'),
 (5, 'vaf_auto3.jpg'),
 (6, 'vaf_auto1.jpg');



 CREATE TABLE menu (
    id int(11) not NULL AUTO_INCREMENT,
    items VARCHAR(255),
    PRIMARY KEY (id)
 );

 INSERT INTO menu (id,items) VALUES
 (1,'inicio'),
 (2,'peliculas'),
 (3,'personajes'),
 (4,'vehiculos'),
 (5,'lineas-temporales'),
 (6, 'creditos');

