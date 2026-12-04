--s4174703

use `futuretech`;


SELECT
    Students.`StudentID`,
    `SFName`,
    `SLName`,
    `Results`.`CourseCode`,
    `Results`.`Semester`,
    `Results`.`Result`
    FROM Students JOIN `Results` ON `Results`.`StudentID`=`Students`.`StudentID`;


SELECT
    `Students`.`StudentID`,
    `SFName`,
    `SLName`,
    `Results`.`CourseCode`,
    `Results`.`Semester`,
    `Results`.`Result`,
    `Courses`.`CName`,
    `Courses`.`Points`
    FROM `Students` JOIN `Results` ON `Results`.`StudentID`=`Students`.`StudentID`
    JOIN `Courses` ON `Courses`.`CourseCode`=`Results`.`CourseCode`;



    SELECT
        Students.StudentID,
        Students.SFName,
        Students.SLName,
        CourseCode,
        Semester,
        Result
        FROM `Results` JOIN `Students` ON `Students`.`StudentID` = `Results`.`StudentID` HAVING MAX(Results.`Result`);
