CREATE DATABASE IF NOT EXISTS paw_network;
USE paw_network;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user'
);

CREATE TABLE pets (
    pet_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species VARCHAR(50) NOT NULL,
    breed VARCHAR(100) NOT NULL,
    age TINYINT(3) UNSIGNED NOT NULL,
    gender ENUM('Male','Female') NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    status ENUM('available','pending','fostered','adopted') NOT NULL DEFAULT 'available',
    listed_as ENUM('fostering','adoption') NOT NULL,
    owner_id INT NOT NULL,
    CONSTRAINT fk_pets_owner FOREIGN KEY (owner_id) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE medical_records (
    pet_id INT NOT NULL,
    record_no INT NOT NULL,
    vet_name VARCHAR(100) NOT NULL,
    notes TEXT NOT NULL,
    PRIMARY KEY (pet_id, record_no),
    CONSTRAINT fk_medical_pet FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE adoptions (
    adopt_id INT AUTO_INCREMENT PRIMARY KEY,
    adopt_date DATE NOT NULL,
    adoption_price DECIMAL(10,2) NOT NULL,
    pet_id INT NOT NULL,
    adopted_by INT NOT NULL,
    approved_by INT NOT NULL,
    CONSTRAINT fk_adopt_pet FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_adopt_user FOREIGN KEY (adopted_by) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_adopt_admin FOREIGN KEY (approved_by) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE fosters (
    foster_id INT AUTO_INCREMENT PRIMARY KEY,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    foster_fee DECIMAL(10,2) NOT NULL,
    pet_id INT NOT NULL,
    fostered_by INT NOT NULL,
    CONSTRAINT fk_foster_pet FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_foster_user FOREIGN KEY (fostered_by) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO users (user_id, name, email, password, phone, address, role) VALUES
(1, 'Admin One', 'admin1@pawnetwork.com', 'admin123', '9876543200', '12 MG Road, Bengaluru', 'admin'),
(2, 'Admin Two', 'admin2@pawnetwork.com', 'admin123', '9876543209', '45 Park Street, Kolkata', 'admin'),
(3, 'Priya Sharma', 'priya@gmail.com', 'priya123', '9876543201', '21 Indiranagar, Bengaluru', 'user'),
(4, 'Arjun Mehta', 'arjun@gmail.com', 'arjun123', '9876543202', '88 Bandra West, Mumbai', 'user'),
(5, 'Sneha Nair', 'sneha@gmail.com', 'sneha123', '9876543203', '14 Marine Drive, Kochi', 'user'),
(6, 'Rahul Das', 'rahul@gmail.com', 'rahul123', '9876543204', '7 Salt Lake, Kolkata', 'user'),
(7, 'Meena Pillai', 'meena@gmail.com', 'meena123', '9876543205', '33 Anna Nagar, Chennai', 'user');

INSERT INTO pets (pet_id, name, species, breed, age, gender, photo_url, status, listed_as, owner_id) VALUES
(1, 'Buddy', 'Dog', 'Golden Retriever', 3, 'Male', 'https://images.dog.ceo/breeds/schnauzer-giant/n02097130_2164.jpg', 'available', 'fostering', 3),
(2, 'Luna', 'Cat', 'Persian', 2, 'Female', 'https://cdn2.thecatapi.com/images/ds9.jpg', 'fostered', 'fostering', 4),
(3, 'Max', 'Dog', 'Labrador', 4, 'Male', 'https://images.dog.ceo/breeds/bullterrier-staffordshire/n02093256_1757.jpg', 'available', 'fostering', 5),
(4, 'Whiskers', 'Cat', 'Siamese', 1, 'Female', 'https://cdn2.thecatapi.com/images/ea2.jpg', 'available', 'fostering', 6),
(5, 'Rocky', 'Dog', 'German Shepherd', 5, 'Male', 'https://images.dog.ceo/breeds/vizsla/n02100583_10960.jpg', 'fostered', 'fostering', 7),
(6, 'Milo', 'Dog', 'Beagle', 2, 'Male', 'https://images.dog.ceo/breeds/beagle/n02088364_11136.jpg', 'available', 'fostering', 3),
(7, 'Bella', 'Dog', 'Poodle', 3, 'Female', 'https://images.dog.ceo/breeds/poodle-standard/n02113799_2280.jpg', 'adopted', 'adoption', 4),
(8, 'Oliver', 'Cat', 'Maine Coon', 2, 'Male', 'https://cdn2.thecatapi.com/images/MTY3ODIyMQ.jpg', 'adopted', 'adoption', 5),
(9, 'Daisy', 'Dog', 'Cocker Spaniel', 4, 'Female', 'https://images.dog.ceo/breeds/spaniel-cocker/n02102318_4172.jpg', 'adopted', 'adoption', 6),
(10, 'Simba', 'Cat', 'Bengal', 1, 'Male', 'https://cdn2.thecatapi.com/images/O3btzLlsO.png', 'adopted', 'adoption', 7),
(11, 'Coco', 'Dog', 'Pomeranian', 2, 'Female', 'https://images.dog.ceo/breeds/pomeranian/n02112018_5091.jpg', 'available', 'adoption', 3),
(12, 'Nala', 'Cat', 'British Shorthair', 3, 'Female', 'https://cdn2.thecatapi.com/images/s4wSI1JP4.jpg', 'available', 'adoption', 4),
(13, 'Charlie', 'Dog', 'Sealyham Terrier', 3, 'Male', 'https://images.dog.ceo/breeds/terrier-sealyham/n02095889_6583.jpg', 'available', 'adoption', 5),
(14, 'Bruno', 'Dog', 'Bloodhound', 4, 'Male', 'https://images.dog.ceo/breeds/hound-blood/n02088466_8969.jpg', 'available', 'adoption', 6),
(15, 'Ruby', 'Dog', 'Rhodesian Ridgeback', 2, 'Female', 'https://images.dog.ceo/breeds/ridgeback-rhodesian/n02087394_7579.jpg', 'available', 'adoption', 7),
(16, 'Cleo', 'Cat', 'Ragdoll', 2, 'Female', 'https://cdn2.thecatapi.com/images/b2r.png', 'available', 'adoption', 3),
(17, 'Leo', 'Cat', 'Tabby', 1, 'Male', 'https://cdn2.thecatapi.com/images/zTiuUpmqf.jpg', 'available', 'adoption', 4);

INSERT INTO medical_records (pet_id, record_no, vet_name, notes) VALUES
(1, 1, 'Dr. Kavita Rao', 'Annual rabies and DHPP vaccination completed.'),
(1, 2, 'Dr. Vivek Menon', 'Routine dental cleaning and deworming completed.'),
(2, 1, 'Dr. Ananya Sen', 'FVRCP vaccination and general health checkup passed.'),
(2, 2, 'Dr. Rajesh Iyer', 'Spayed and microchipped; healthy coat and weight.'),
(3, 1, 'Dr. Kavita Rao', 'Core vaccinations updated; mild ear cleaning done.'),
(3, 2, 'Dr. Vivek Menon', 'Joint checkup normal; cleared for fostering.'),
(4, 1, 'Dr. Ananya Sen', 'First-year vaccinations and deworming completed.'),
(4, 2, 'Dr. Rajesh Iyer', 'Spayed; healthy appetite and active.'),
(5, 1, 'Dr. Kavita Rao', 'Rabies booster and tick prevention treatment done.'),
(5, 2, 'Dr. Vivek Menon', 'Physical exam normal; cleared for foster care.'),
(6, 1, 'Dr. Ananya Sen', 'DHPP and rabies vaccines up to date.'),
(6, 2, 'Dr. Rajesh Iyer', 'Dewormed and microchipped; healthy.'),
(7, 1, 'Dr. Kavita Rao', 'Full vaccination panel completed; spayed.'),
(7, 2, 'Dr. Vivek Menon', 'Pre-adoption health check cleared.'),
(8, 1, 'Dr. Ananya Sen', 'FVRCP and rabies vaccines administered.'),
(8, 2, 'Dr. Rajesh Iyer', 'Neutered and cleared for adoption.'),
(9, 1, 'Dr. Kavita Rao', 'Ear and dental checkup completed; healthy.'),
(9, 2, 'Dr. Vivek Menon', 'Booster shots updated; cleared for adoption.'),
(10, 1, 'Dr. Ananya Sen', 'Kitten vaccination series completed.'),
(10, 2, 'Dr. Rajesh Iyer', 'Neutered and dewormed; healthy.'),
(11, 1, 'Dr. Kavita Rao', 'Core vaccines and flea treatment done.'),
(11, 2, 'Dr. Vivek Menon', 'Routine checkup normal; cleared for adoption.'),
(12, 1, 'Dr. Ananya Sen', 'FVRCP vaccination and blood panel normal.'),
(12, 2, 'Dr. Rajesh Iyer', 'Spayed and microchipped; healthy.'),
(13, 1, 'Dr. Kavita Rao', 'Annual rabies and DHPP vaccination completed; healthy weight.'),
(13, 2, 'Dr. Vivek Menon', 'Dental checkup and deworming completed; cleared for adoption.'),
(14, 1, 'Dr. Ananya Sen', 'Full physical exam and tick prevention treatment done.'),
(14, 2, 'Dr. Vivek Menon', 'Booster shots updated; ears and joints checked healthy.'),
(15, 1, 'Dr. Kavita Rao', 'Spayed and microchipped; recovery normal.'),
(15, 2, 'Dr. Rajesh Iyer', 'Core vaccinations complete; active and healthy.'),
(16, 1, 'Dr. Ananya Sen', 'FVRCP and rabies vaccines administered; spayed.'),
(16, 2, 'Dr. Rajesh Iyer', 'Routine blood panel normal; flea-free and healthy.'),
(17, 1, 'Dr. Kavita Rao', 'First-year vaccinations and deworming completed.'),
(17, 2, 'Dr. Vivek Menon', 'Neutered and cleared for adoption; good appetite.');

INSERT INTO adoptions (adopt_id, adopt_date, adoption_price, pet_id, adopted_by, approved_by) VALUES
(1, '2026-09-15', 2500.00, 7, 3, 1),
(2, '2026-09-28', 3000.00, 8, 4, 1),
(3, '2026-10-10', 2000.00, 9, 5, 2),
(4, '2026-10-25', 1500.00, 10, 6, 2);

INSERT INTO fosters (foster_id, start_date, end_date, foster_fee, pet_id, fostered_by) VALUES
(1, '2026-10-01', '2026-12-01', 500.00, 5, 7),
(2, '2026-11-01', '2027-01-01', 300.00, 2, 6);
