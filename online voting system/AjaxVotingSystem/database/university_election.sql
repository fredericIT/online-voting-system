CREATE DATABASE IF NOT EXISTS university_election;
USE university_election;

DROP TABLE IF EXISTS votes;
DROP TABLE IF EXISTS candidates;

CREATE TABLE candidates (
    candidate_id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    photograph VARCHAR(255) DEFAULT NULL,
    department VARCHAR(150) NOT NULL,
    manifesto TEXT NOT NULL,
    PRIMARY KEY (candidate_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE votes (
    vote_id INT NOT NULL AUTO_INCREMENT,
    student_id VARCHAR(50) NOT NULL,
    candidate_id INT NOT NULL,
    voting_datetime DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (vote_id),
    UNIQUE KEY uq_votes_student_id (student_id),
    KEY idx_votes_candidate_id (candidate_id),
    CONSTRAINT fk_votes_candidate_id
        FOREIGN KEY (candidate_id) REFERENCES candidates(candidate_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO candidates (full_name, photograph, department, manifesto) VALUES
('Uwase Keza', 'assets/images/default-candidate.svg', 'Computer Science', 'I will improve access to digital learning resources, streamline student support systems, and build a more connected campus community.'),
('Mugisha Ntwali', 'assets/images/default-candidate.svg', 'Business Administration', 'My manifesto focuses on entrepreneurship workshops, internship placement support, and student-led innovation initiatives across the faculty.'),
('Ingabire Ineza', 'assets/images/default-candidate.svg', 'Engineering', 'I will advocate for practical lab infrastructure, safer campus transport, and stronger collaboration between engineering students and local industry partners.');

-- Optional test data is intentionally omitted from the default dataset. Insert additional votes only in a separate testing environment.
