--s4174703

use `futuretech`;

UPDATE `Students`
SET `City` = "Carlton", `SMobile` = 04167784837 WHERE `StudentID` = 1;
SELECT `City` FROM `Students`;

UPDATE `Students`
SET `AmountDue` *= 0.8;
SELECT `AmountDue` FROM `Students`;
