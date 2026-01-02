-- Database: voting_system

CREATE DATABASE IF NOT EXISTS voting_system;
USE voting_system;

-- Table structure for table `users`
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  voted INT(1) DEFAULT 0,
  PRIMARY KEY (id)
);

-- Table structure for table `candidates`
CREATE TABLE IF NOT EXISTS candidates (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,
  votes INT(11) DEFAULT 0,
  PRIMARY KEY (id)
);

-- Dumping data for table `candidates`
INSERT INTO candidates (name, votes) VALUES
('Candidate A', 0),
('Candidate B', 0),
('Candidate C', 0),
('Candidate D', 0);
