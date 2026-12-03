Create Database book_review_db;
Use book_review_db;

CREATE TABLE authors (
  id int PRIMARY KEY AUTO_INCREMENT,
  full_name varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  user_name varchar(255) NOT NULL,
  password varchar(255)
);

CREATE TABLE categories (
  id int PRIMARY KEY AUTO_INCREMENT,
  name varchar(255) NOT NULL,
  description varchar(5000) NULL,
  position int NOT NULL
);


CREATE TABLE reviews (
  id int PRIMARY KEY AUTO_INCREMENT,
  title varchar(255) NOT NULL,
  summary varchar(500) NULL,
  content varchar(5000) NULL,
  image_name varchar(255) NULL,
  author_id int NOT NULL,
  CONSTRAINT fk_author FOREIGN KEY (author_id) REFERENCES authors(id),

  category_id int NOT NULL,
  created_at datetime NOT NULL
);

ALTER TABLE reviews
ADD CONSTRAINT fk_category FOREIGN KEY (category_id) REFERENCES categories(id);

ALTER TABLE categories
ADD CONSTRAINT check_position CHECK (position > 0);

INSERT INTO categories(name, description, position) VALUES('Psychology', 'Books on psychology', 1);
INSERT INTO categories(name, description, position) VALUES('Society', 'Books on social issues', 2);
