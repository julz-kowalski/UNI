--s4174703

use futuretech;

SELECT * FROM `Teachers`;
SELECT DISTINCT `City` FROM `Students`;
SELECT * FROM `Classes` WHERE `ClassDay` = 'Monday';
SELECT * FROM `Results` WHERE `Result` < 50 ORDER BY `StudentID` DESC;
SELECT * FROM `Results` WHERE `Result` >= 50;
SELECT * FROM `Results` WHERE `Result` != NULL;
SELECT * FROM `Results` WHERE `Result` BETWEEN 80 AND 100 ORDER BY `Result` DESC;
SELECT * FROM `Teachers` WHERE `TFName` LIKE "Jo%";
SELECT * FROM `Programs` WHERE `ProgramManager` IN('jessica','jackson');
SELECT * FROM `Students` WHERE `City` IN('Carlton','Melbourne');
SELECT * FROM `Students` WHERE (`SFName` IN('max') AND (`SLName` IN('maxson')))
