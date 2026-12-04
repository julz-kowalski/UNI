CREATE DATABASE IF NOT EXISTS `ExploreTechEvents` CHARACTER SET utf8;

USE `ExploreTechEvents`;


CREATE TABLE  IF NOT EXISTS `event`(
    id INT AUTO_INCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    skills VARCHAR(255) DEFAULT 'No skills required',
    `date` DATE,
    description TEXT DEFAULT '',
    PRIMARY KEY(id)
);

CREATE TABLE IF NOT EXISTS contact_us(
    id INT AUTO_INCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    description TEXT NOT NULL,
    PRIMARY KEY(id)
);
INSERT INTO `event`(name, image, location, `date`)
VALUES
('Fin Crime Data & Tech Dinner','event1.jpg','Museum Bar Lourinha','26/08/27'),
('Tech House Party','event2.jpg','Northland Centre','26/09/18'),
('Techology Rewriting Us','event3.jpg','Museum Hotel Nacional','26/11/08'),
('Tech Panda x Kenzani','event4.jpg','Docklands Royal Melbourne Hotel','26/08/28'),
('VC Networking & Tech Pitch','event5.jpg','Little Italy Melbourne Central Lion Hotel','26/08/26'),
('Tech Term','event6.jpg','Preston Library','26/08/26');
