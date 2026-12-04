--s4174703

use `futuretech`;

ALTER TABLE `Teachers`
ADD `MobileNum` INT(10);
SELECT `MobileNum` FROM `Teachers`;

ALTER TABLE `Courses`
MODIFY `HPWeek` DECIMAL(5,2);
SELECT `HPWeek` FROM `Courses`;
