-- 1. Parent Table: levels (eliminates transitive dependency for 3NF)
CREATE TABLE levels (
    level_id INT AUTO_INCREMENT PRIMARY KEY,
    level_name VARCHAR(50) NOT NULL UNIQUE,
    level_description VARCHAR(255) NOT NULL
);


-- 2. Course Table: courses (references levels)
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    duration_weeks INT NOT NULL,
    level_id INT NOT NULL,
    FOREIGN KEY (level_id) REFERENCES levels(level_id)
);

-- 3. Resource Table: resources (references courses)
CREATE TABLE resources (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    resource_type VARCHAR(50) NOT NULL,
    estimated_minutes INT NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);


-- 4: INSERT SAMPLE DATA

INSERT INTO levels (level_name, level_description) VALUES
('Beginner', 'Foundational topics for students starting from scratch.'),
('Intermediate', 'Requires basic computing or programming knowledge.'),
('Advanced', 'Specialized topics for experienced learners.');

INSERT INTO courses (title, description, image_path, duration_weeks, level_id) VALUES
('Web Development', 'Learn HTML and CSS.', 'assets/images/web-development.png', 6, 1),
('Programming', 'Learn programming basics.', 'assets/images/programming.png', 6, 1),
('Cybersecurity', 'Learn online security.', 'assets/images/cybersecurity.png', 6, 2);

INSERT INTO resources (course_id, title, description, resource_type, estimated_minutes) VALUES
(1, 'HTML Study Notes', 'Learn HTML structure, elements and basic tags.', 'Notes', 30),
(1, 'CSS Learning Guide', 'Understand CSS selectors, properties, Flexbox and Grid.', 'Guide', 45),
(1, 'Introduction to Web Development', 'Video walkthrough covering webpage structure.', 'Video', 15),
(2, 'Programming Fundamentals', 'Study variables, conditions, loops and functions.', 'Notes', 40),
(2, 'Study Audio Lesson', 'Listen to an educational audio lesson on logic building.', 'Audio', 20);


-- STEP 5: JOIN QUERIES (INNER JOIN vs LEFT JOIN)

SELECT
    c.course_id,
    c.title AS course_title,
    r.title AS resource_title,
    r.resource_type
FROM courses c
INNER JOIN resources r ON c.course_id = r.course_id;

-- 5B. 3-Table INNER JOIN: Combine levels, courses, and resources

SELECT
    c.title AS course_title,
    l.level_name,
    r.title AS resource_title,
    r.resource_type,
    r.estimated_minutes
FROM courses c
INNER JOIN levels l ON c.level_id = l.level_id
INNER JOIN resources r ON c.course_id = r.course_id;

-- 5C. LEFT JOIN: Keeps ALL courses even if they have NO resources

SELECT
    c.course_id,
    c.title AS course_title,
    r.title AS resource_title,
    r.resource_type
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id;


-- 6: CREATE AND QUERY A VIEW

CREATE VIEW course_resources AS
SELECT
    c.course_id,
    c.title AS course_title,
    l.level_name,
    c.duration_weeks,
    r.resource_id,
    r.title AS resource_title,
    r.resource_type,
    r.estimated_minutes
FROM courses c
INNER JOIN levels l ON c.level_id = l.level_id
INNER JOIN resources r ON c.course_id = r.course_id;

-- Test the View:
SELECT * FROM course_resources;
SELECT course_title, resource_title FROM course_resources WHERE level_name = 'Beginner';


-- STEP 7: AGGREGATION AND GROUP BY

-- 7A. Count number of resources per course (including 0 for Cybersecurity)

SELECT
    c.course_id,
    c.title AS course_title,
    COUNT(r.resource_id) AS resource_count
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title;

-- 7B. Total, Average, Shortest, and Longest study time per course
SELECT
    c.title AS course_title,
    COUNT(r.resource_id) AS resource_count,
    SUM(r.estimated_minutes) AS total_minutes,
    AVG(r.estimated_minutes) AS avg_minutes,
    MIN(r.estimated_minutes) AS shortest_minutes,
    MAX(r.estimated_minutes) AS longest_minutes
FROM courses c
LEFT JOIN resources r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title;


-- STEP 8: COMMON TABLE EXPRESSION (CTE)
-- Summarize resource stats per course in a named CTE, then sort

WITH ResourceCounts AS (
    SELECT
        c.course_id,
        c.title AS course_title,
        l.level_name,
        COUNT(r.resource_id) AS resource_count,
        SUM(r.estimated_minutes) AS total_minutes
    FROM courses c
    INNER JOIN levels l ON c.level_id = l.level_id
    LEFT JOIN resources r ON c.course_id = r.course_id
    GROUP BY c.course_id, c.title, l.level_name
)
SELECT *
FROM ResourceCounts
ORDER BY resource_count DESC;
