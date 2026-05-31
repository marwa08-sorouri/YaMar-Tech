CREATE TABLE messages(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100),

    prenom VARCHAR(100),

    telephone VARCHAR(20),

    email VARCHAR(150),

    message TEXT,

    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);