--s4174703

use `futuretech`;

DELETE FROM `Students` WHERE `StudentID` ORDER BY `StudentID` DESC LIMIT 1;
SELECT `StudentID` FROM `Students`;
DELETE FROM `Classes` WHERE `ClassDay` = 'Saturday';
SELECT `ClassDay` From `Classes`;
