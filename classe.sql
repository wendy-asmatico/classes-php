-- Active: 1753278632562@@127.0.0.1@3306@classe_php
CREATE DATABASE classe_php;

USE classe_php;

CREATE TABLE User (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(100),
    password VARCHAR(255),
    email VARCHAR(100),
    firstname VARCHAR(255),
    lastname VARCHAR(255)
)

