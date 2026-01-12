/* -----------------------------------------------------------
   1) CREATE DATABASE (only if it does not already exist)
------------------------------------------------------------ */
CREATE DATABASE IF NOT EXISTS child_management;

/* Select the database so all commands run inside it */
USE child_management;



/* -----------------------------------------------------------
   2) CREATE TABLE: children
      This table stores:
      - Child personal details
      - Uploaded image filename
      - 12 developmental domain questions (Yes/No)
      - Auto timestamp
------------------------------------------------------------ */

CREATE TABLE `children` (

  /* Primary Key - Unique ID for each child */
  `child_id` int(11) NOT NULL AUTO_INCREMENT,

  /* Basic child information */
  `child_name` varchar(100) NOT NULL,     -- Full name of the child
  `dob` date NOT NULL,                    -- Date of birth
  `age_group` varchar(10) NOT NULL,       -- Selected age group (example: 3-4)
  `gender` varchar(10) NOT NULL,          -- Male / Female
  `center` varchar(50) NOT NULL,          -- Center / School name

  /* Image file stored as filename (not actual image) */
  `child_image` varchar(255) NOT NULL,    -- Path or filename of uploaded image

  /* LANGUAGE DEVELOPMENT QUESTIONS */
  `lang_q1` ENUM('Yes','No') NOT NULL,
  `lang_q2` ENUM('Yes','No') NOT NULL,
  `lang_q3` ENUM('Yes','No') NOT NULL,

  /* MOTOR SKILL QUESTIONS */
  `motor_q1` ENUM('Yes','No') NOT NULL,
  `motor_q2` ENUM('Yes','No') NOT NULL,
  `motor_q3` ENUM('Yes','No') NOT NULL,

  /* SOCIAL SKILL QUESTIONS */
  `social_q1` ENUM('Yes','No') NOT NULL,
  `social_q2` ENUM('Yes','No') NOT NULL,
  `social_q3` ENUM('Yes','No') NOT NULL,

  /* COGNITIVE SKILL QUESTIONS */
  `cog_q1` ENUM('Yes','No') NOT NULL,
  `cog_q2` ENUM('Yes','No') NOT NULL,
  `cog_q3` ENUM('Yes','No') NOT NULL,

  /* Auto-create timestamp when row is inserted */
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),

  /* Set child_id as the PRIMARY KEY */
  PRIMARY KEY (`child_id`)
) 
ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4;




/* -----------------------------------------------------------
   3) INSERT TEST DATA
      This is a demo record used to test your table.
------------------------------------------------------------ */

INSERT INTO children 
(
  child_name, dob, age_group, gender, center, child_image,
  lang_q1, lang_q2, lang_q3,
  motor_q1, motor_q2, motor_q3,
  social_q1, social_q2, social_q3,
  cog_q1, cog_q2, cog_q3
)
VALUES
(
  'Test Child',                -- Name
  '2020-05-12',                -- Date of birth
  '3-4',                       -- Age group
  'Male',                      -- Gender
  'Test Center',               -- Center name
  'test.jpg',                  -- Demo image filename

  /* LANGUAGE */
  'Yes','No','Yes',

  /* MOTOR */
  'No','Yes','No',

  /* SOCIAL */
  'Yes','Yes','No',

  /* COGNITIVE */
  'No','Yes','Yes'
);

