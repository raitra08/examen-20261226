CREATE DATABASE examCooperative;
USE examCooperative;

CREATE TABLE parcelle(
    id INT AUTO_INCREMENT PRIMARY KEY,
    parcelle VARCHAR(50),
    surface FLOAT
);

CREATE TABLE intervvention(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_affectation INT,
    id_parcelle INT,
    dateDebut DATETIME,
    dateFin DATETIME,
    recette FLOAT,
    carburant FLOAT
);