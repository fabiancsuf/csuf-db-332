

 CREATE DATABASE IF NOT EXISTS UniDB; -- Creating Database

 USE UniDB; -- Select Database to edit, now in UniDB state



-- ====== Creating Tables ======

--	Template
--	CREATE TABLE <table_name> (
--		<col_name> <data_type> CONSTRAINTS,
--		...,
--		...
--	);

-- Constraints: Worried about data manipulation

-- Professor Table

CREATE TABLE IF NOT EXISTS Professors ( -- Complete

	prof_ssn VARCHAR(9) PRIMARY KEY,
	prof_name VARCHAR(300) NOT NULL, -- (first:100 + middle:100 + last: 100)
	prof_street_address VARCHAR(100) NOT NULL,-- 72 longest street address name in world
	prof_city VARCHAR(200) NOT NULL,-- 169 characters in world
	prof_area_code VARCHAR(3) NOT NULL,-- 3 Digits aprat ofphone number
	prof_digit_number VARCHAR(7), -- 15 digits (E.164 Standard)
	prof_sex VARCHAR(6) NOT NULL,-- (male) / (female) / (other)
	prof_title VARCHAR(9) NOT NULL,-- (professor) / (doctor)
	prof_salary DECIMAL(10,2) NOT NULL
);


CREATE TABLE IF NOT EXISTS CollegeDegrees -- Complete
(
	coldeg_prof_ssn VARCHAR(9) NOT NULL, -- 9: ssn constraint
	coldeg_degree	VARCHAR(100) NOT NULL, -- 100: Buffer Value

	PRIMARY KEY(coldeg_prof_ssn, coldeg_degree),

	FOREIGN KEY(coldeg_prof_ssn)
		REFERENCES Professors(prof_ssn)
);



CREATE TABLE IF NOT EXISTS Departments ( -- Complete

	dep_number VARCHAR(100) PRIMARY KEY, -- 100: buffer value
	dep_name VARCHAR(100) NOT NULL, -- 100: buffer value
	dep_phone_number VARCHAR(15), -- 15: # Standard
	dep_office_location VARCHAR(100), -- 100: buffer value
	dep_prof_ssn VARCHAR(9) DEFAULT NULL, -- 100: buffer value

	FOREIGN KEY (dep_prof_ssn)
		REFERENCES Professors(prof_ssn)
	
);


CREATE TABLE IF NOT EXISTS Students ( -- Complete
	stud_cwid VARCHAR(9) PRIMARY KEY, -- cwid always 9
	stud_first_name VARCHAR(100) NOT NULL, -- 100: buffer value
	stud_last_name VARCHAR(100) NOT NULL, -- 100: buffer value
	stud_address VARCHAR(100),  -- 100: buffer value
	stud_phone_number VARCHAR(15), -- 15: # Standard
	stud_major VARCHAR(100) DEFAULT NULL,  -- 100: buffer value
	stud_dep_number VARCHAR(100) DEFAULT NULL, -- 100: buffer value


	FOREIGN KEY (stud_dep_number)
		REFERENCES Departments(dep_number)
	
);


CREATE TABLE IF NOT EXISTS Courses ( -- COMPLETE

	cour_number VARCHAR(100) PRIMARY KEY, -- CSUF uses this template of 0-999 so copying
	cour_title VARCHAR(100)  NOT NULL, -- 100: buffer value
	cour_text_book VARCHAR(100),	-- 100: buffer value
	cour_units INT NOT NULL, -- INT: combinable
	cour_dep_number VARCHAR(100) NOT NULL, -- 100: buffer value
 
	FOREIGN KEY (cour_dep_number)
		REFERENCES Departments(dep_number)

);

CREATE TABLE IF NOT EXISTS Sections( -- COMPLETE

	sec_number VARCHAR(100), -- 100: Buffer value
	sec_cour_number VARCHAR(100) NOT NULL,
	sec_class_room	VARCHAR(100), -- 100: Buffer value 
	sec_number_of_seats INT NOT NULL,
	sec_meet_days VARCHAR(100), -- 100: buffer value
	sec_start_time TIME, -- 10: ex: 10:30am
	sec_end_time TIME, -- 10: ex 10:30pm
	sec_prof_ssn VARCHAR(9), -- 9: ssn len req
	

	PRIMARY KEY (sec_number, sec_cour_number),
	
	FOREIGN KEY (sec_cour_number)
		REFERENCES Courses(cour_number),

	FOREIGN KEY (sec_prof_ssn)
		REFERENCES Professors(prof_ssn)
	
);


CREATE TABLE IF NOT EXISTS Enrollment -- COMPLETE
(
	enr_stud_cwid VARCHAR(9) NOT NULL,-- 9: cwid num CSUF
	enr_cour_number VARCHAR(100) NOT NULL, -- 100: buffer value
	enr_sec_number VARCHAR(100) NOT NULL, -- 100: buffer value
	enr_grade VARCHAR(2),  -- 2: ex: A+, B-, C, etc.
	
	
	PRIMARY KEY (enr_stud_cwid, enr_cour_number, enr_sec_number),

	FOREIGN KEY (enr_sec_number, enr_cour_number)
		REFERENCES Sections(sec_number, sec_cour_number),

	FOREIGN KEY (enr_stud_cwid)
		REFERENCES Students(stud_cwid)
);


CREATE TABLE IF NOT EXISTS Prerequisite -- COMPLETE
(

	pre_number VARCHAR(100) NOT NULL, -- 100: Buffer Value
	pre_cour_number VARCHAR(100) NOT NULL, -- 100: Buffer Value

	PRIMARY KEY (pre_number, pre_cour_number),

	FOREIGN KEY (pre_number)
		REFERENCES Courses(cour_number),

	FOREIGN KEY (pre_cour_number)
		REFERENCES Courses(cour_number)
);


CREATE TABLE IF NOT EXISTS Minor
(
	min_stud_cwid VARCHAR(9) NOT NULL, -- 9: csuf constraint
	min_dep_number VARCHAR(100) NOT NULL, -- 100: buffer value
	min_degree VARCHAR(100) NOT NULL, -- 100: buffer value

	PRIMARY KEY(min_stud_cwid, min_dep_number),

	FOREIGN KEY (min_stud_cwid)
		REFERENCES Students(stud_cwid),
	FOREIGN KEY (min_dep_number)
		REFERENCES Departments(dep_number)
	
);


