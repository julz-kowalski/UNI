CREATE DATABASE IF NOT EXISTS CourseInventory;

USE CourseInventory;

CREATE TABLE IF NOT EXISTS `Course`(
    `id` INT NOT NULL AUTO_INCREMENT,
    `Code` INT NOT NULL,
    `Name` VARCHAR(255) NOT NULL,
    `Duration` INT NOT NULL,
    `Instructor` VARCHAR(255),
    PRIMARY KEY(`id`)
);
INSERT INTO `Course` (`Code`,`Name`,`Duration`,`Instructor`) VALUES
(521,'Science',12,'Jared'),
(525,'Humanities',6,'Jen'),
(941,'Law',18,'John'),
(20,'Technology',18,'jackson'),
(550,'Computer Science',12,'Jess`'),
(255,'Electrical Engineering',6,'Janet'),
(917,'Chemistry',18,'Jet'),
(864,'Engineering',18,'Jensen'),
(476,'Aerospace Engineering',18,'Jets'),
(864,'Extra Law',18,'Jensens')
