USE UniDB;

-- =========================================
-- ADD 19 ENROLLMENTS
-- The existing enrollment (100123456, CPSC-121, 1001)
-- is already in the table, giving 20 total records.
-- =========================================

INSERT INTO Enrollment
(
    enr_stud_cwid,
    enr_cour_number,
    enr_sec_number,
    enr_grade
)
VALUES

-- Computer Science: CPSC-121, section 1001 / 1002
('100234567', 'CPSC-121', '1001', 'B+'),
('100345678', 'CPSC-121', '1002', 'A-'),
('100456789', 'CPSC-121', '1002', 'B'),
('100567890', 'CPSC-121', '1001', 'A-'),

-- Computer Science: CPSC-335, section 1003 / 1004
('100678901', 'CPSC-335', '1003', 'B+'),
('100789012', 'CPSC-335', '1004', 'A-'),
('100890123', 'CPSC-335', '1004', 'B'),
('100123456', 'CPSC-335', '1003', 'A'),

-- Mathematics: MATH-150A, section 1005 / 1006
('100234567', 'MATH-150A', '1005', 'A'),
('100345678', 'MATH-150A', '1006', 'B'),
('100456789', 'MATH-150A', '1006', 'A-'),
('100567890', 'MATH-150A', '1005', 'B+'),

-- Mathematics: MATH-150B, section 1007 / 1008
('100678901', 'MATH-150B', '1007', 'A'),
('100789012', 'MATH-150B', '1008', 'B+'),
('100890123', 'MATH-150B', '1008', 'A-'),
('100123456', 'MATH-150B', '1007', 'B'),

-- Additional enrollments in existing sections
('100345678', 'MATH-150A', '1005', 'B+'),
('100567890', 'CPSC-335', '1003', 'A-'),
('100789012', 'CPSC-121', '1001', 'B');

-- Display all enrollments
SELECT * FROM Enrollment;

-- Verify the total number of enrollments
SELECT COUNT(*) AS total_enrollments
FROM Enrollment;
