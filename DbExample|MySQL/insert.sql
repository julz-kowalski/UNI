--s4174703

USE `futuretech`;

INSERT INTO Courses(`CName`,`HPWeek`,`Points`) VALUES
('history',4,50),
('marriage law',4,30),
('humanities',2,35),
('applied maths',6,50),
('database design', 4,50),
('history of qing dynasty',4,30),
('geology',2,35),
('intermediate chemistry',6,50),
('electrodynamics',2,35),
('information technology',6,50);

INSERT INTO Teachers(`TFName`,`TLName`,`TMobile`) VALUES
('jackson','hugh','0475143216'),
('james','jackson','0475123456'),
('hugh','mann','0475127486'),
('johnson','smith','0475575653'),
('jennifer','johnson','0475703764'),
('jamie','smith','0487937652'),
('jess','mann','0471428796'),
('maxson','smith','0475088310'),
('misty','hugh','0497391876'),
('smith','johnson','0497278795');

INSERT INTO Programs(`ProgramName`,`ProgramManager`) VALUES
('Diploma of IT','jessica'),
('Bachelor of Law','james'),
('Masters of History','jackson'),
('Masters of IT','jemica'),
('Bachelors of History','jackaranda');

INSERT INTO Students(`SFName`,`SLName`,`SMobile`,`City`,`DateEnrolled`,`AmountDue`,`ProgramNo`) VALUES
('max','wilde','0485964903','Melbourne','2026-01-01',14000,2),
('jack','smith','0488684993','Melbourne','2026-01-01',14205,2),
('james','jameson','0485988083','Melbourne','2026-01-01',12008,2),
('jex','joxson','0467394903','Melbourne','2026-01-01',14000,2),
('max','maxson','0489797234','Melbourne','2026-01-01',500,2),
('connor','maggs','0485990796','Melbourne','2025-01-01',0,3),
('jess','jessica','0486796837','Melbourne','2025-01-01',900,5),
('jensen','huang','0498088733','Melbourne','2025-01-01',250,4),
('lily','lilton','0488799381','Melbourne','2025-01-01',9786,3),
('lex','luthor','0499887983','Melbourne','2025-01-01',20000,2);

INSERT INTO Classes(`ClassDay`,`NoOfStudents`,`TeacherID`) VALUES
('Monday',22,5),
('Tuesday',14,2),
('Wednesday',15,3),
('Monday',12,3),
('Monday',13,3),
('Monday',19,4),
('Monday',15,7),
('Monday',15,3);

INSERT INTO Students_Classes(`ClassNo`,`StudentID`)VALUES
(4,3),
(4,2),
(4,1),
(3,2),
(3,5),
(3,6),
(3,7),
(3,8),
(3,9);

INSERT INTO Results(`StudentID`,`CourseCode`,`Semester`,`Result`)VALUES
(1,2,2,93),
(1,1,1, NULL),
(1,3,1,74),
(1,4,4, NULL),
(2,1,6,70),
(2,2,3,46),
(2,3,1,99),
(2,4,1,32),
(3,1,1,70),
(3,2,3, NULL),
(3,3,5, NULL),
(3,4,3,90);

INSERT INTO Payments(`PaymentDate`,`FeePaid`,`StudentID`) VALUES
('2028-01-01','none',1),
('2028-01-01','full',2),
('2028-01-22','none',3),
('2028-01-15','partial',4),
('2028-01-21','partial',5),
('2028-01-11','full',6),
('2028-01-01','none',7),
('2028-01-01','none',8),
('2028-01-01','none',9);
