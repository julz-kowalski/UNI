--s4174703

CREATE DATABASE `futuretech`;

USE `futuretech`;

CREATE TABLE `Programs`(
    ProgramNo INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ProgramName VARCHAR(255) NOT NULL,
    ProgramManager VARCHAR(255),
    PRIMARY KEY(ProgramNo)
);
CREATE TABLE `Teachers`(
    TeacherID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    TFName VARCHAR(255) NOT NULL,
    TLName VARCHAR(255),
    TMobile VARCHAR(255),
    Primary Key(TeacherID)
);
CREATE TABLE `Students`(
    StudentID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    SFName VARCHAR(255) NOT NULL,
    SLName VARCHAR(255),
    SMobile VARCHAR(12),
    City VARCHAR(255),
    DateEnrolled DATE NOT NULL,
    AmountDue INT UNSIGNED NOT NULL,
    ProgramNo INT UNSIGNED,
    CONSTRAINT fk_ProgramNo FOREIGN KEY(ProgramNo) REFERENCES Programs(ProgramNo),
    PRIMARY KEY(StudentID)
);
CREATE TABLE `Classes`(
    ClassNo INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ClassDay ENUM('Monday','Tuesday','Wednesday','Thursday','Friday'),
    NoOfStudents INT UNSIGNED NOT NULL,
    TeacherID INT UNSIGNED NOT NULL,
    CONSTRAINT fk_TeacherID FOREIGN KEY(TeacherID) REFERENCES Teachers(TeacherID),
    PRIMARY KEY(ClassNo)
);
CREATE TABLE `Payments`(
    PaymentNo INT UNSIGNED NOT NULL AUTO_INCREMENT,
    PaymentDate DATE NOT NULL,
    FeePaid enum('none','partial','full') NOT NULL,
    StudentID INT UNSIGNED NOT NULL,
    CONSTRAINT fk_StudentID FOREIGN KEY(StudentID) REFERENCES Students(StudentID),
    PRIMARY KEY(PaymentNo)
);
CREATE TABLE `Courses`(
    CourseCode INT UNSIGNED NOT NULL AUTO_INCREMENT,
    CName VARCHAR(255) NOT NULL,
    HPWeek TINYINT UNSIGNED NOT NULL,
    Points TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY(CourseCode)
);
CREATE TABLE `Results`(
    StudentID INT UNSIGNED NOT NULL,
    CourseCode INT UNSIGNED NOT NULL,
    Semester TINYINT UNSIGNED NOT NULL,
    Result TINYINT UNSIGNED,
    CONSTRAINT fk_StudentID2 FOREIGN KEY(StudentID) REFERENCES Students(StudentID),
    CONSTRAINT fk_CourseCode FOREIGN KEY(CourseCode) REFERENCES Courses(CourseCode),
    PRIMARY KEY(StudentID, Semester, CourseCode)
);
CREATE TABLE `Students_Classes`(
    ClassNo INT UNSIGNED NOT NULL,
    StudentID INT UNSIGNED NOT NULL,
    CONSTRAINT fk_StudentID3 FOREIGN KEY(StudentID) REFERENCES Students(StudentID),
    CONSTRAINT fk_ClassNo FOREIGN KEY(ClassNo) REFERENCES Classes(ClassNo),
    PRIMARY KEY(StudentID,ClassNo)
);
