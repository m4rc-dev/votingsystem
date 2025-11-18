CREATE DATABASE elections;
USE elections;

CREATE TABLE Positions(
    posID INT AUTO_INCREMENT PRIMARY KEY,
    posName VARCHAR(50) NOT NULL,
    numOfPositions INT NOT NULL,
    posStat ENUM ('open', 'closed') DEFAULT 'active' NOT NULL
);

CREATE TABLE Candidates(
    candID INT AUTO_INCREMENT PRIMARY KEY,
    candFName VARCHAR(50) NOT NULL,
    candMName VARCHAR(50),
    candLName VARCHAR(50) NOT NULL,
    posID INT NOT NULL,
    candStat ENUM('active', 'inactive') DEFAULT 'active'NOT NULL
);

CREATE TABLE Voters(
    voterID VARCHAR(50) PRIMARY KEY,
    voterPass VARCHAR(50) NOT NULL;
    voterFName VARCHAR(50) NOT NULL,
    voterMName VARCHAR(50),
    voterLName VARCHAR(50) NOT NULL,
    voterStat ENUM ('active', 'inactive') DEFAULT 'active' NOT NULL,
    voted ENUM ('y', 'n') DEFAULT 'n' NOT NULL
);

CREATE TABLE Votes(
    posID INT NOT NULL,
    voterID VARCHAR(50) NOT NULL, 
    candID INT NOT NULL,
    PRIMARY KEY (posID, voterID)
    FOREIGN KEY (posID) REFERENCES Positions(posID),
    FOREIGN kEY (voterID) REFERENCES Voters(voterID),
    FOREIGN KEY (candID) REFERENCES Candidates(candID)
);