CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(15),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Cities Table
CREATE TABLE cities (
    city_id INT AUTO_INCREMENT PRIMARY KEY,
    city_name VARCHAR(100) NOT NULL,
    state_name VARCHAR(100) DEFAULT 'Gujarat'
);

-- Popular places in cities (airport, railway station, tourist spots etc.)
CREATE TABLE places (
    place_id INT AUTO_INCREMENT PRIMARY KEY,
    city_id INT NOT NULL,
    place_name VARCHAR(150) NOT NULL,
    FOREIGN KEY (city_id) REFERENCES cities(city_id) ON DELETE CASCADE
);

-- Famous villages of Gujarat
CREATE TABLE villages (
    village_id INT AUTO_INCREMENT PRIMARY KEY,
    village_name VARCHAR(150) NOT NULL,
    district_name VARCHAR(100) NOT NULL,
    state_name VARCHAR(100) DEFAULT 'Gujarat'
);

INSERT INTO cities (city_name) VALUES
('Ahmedabad'),
('Surat'),
('Vadodara'),
('Rajkot'),
('Bhavnagar'),
('Jamnagar'),
('Junagadh'),
('Gandhinagar'),
('Anand'),
('Morbi'),
('Mehsana'),
('Bhuj'),
('Palanpur'),
('Valsad'),
('Navsari'),
('Porbandar'),
('Veraval'),
('Surendranagar'),
('Patan'),
('Nadiad'),
('Dahod');


INSERT INTO places (city_id, place_name) VALUES
(1, 'Kalupur Railway Station - Ahmedabad'),
(1, 'Navrangpura - Ahmedabad'),
(1, 'SG Highway - Ahmedabad'),
(1, 'Maninagar - Ahmedabad'),
(1, 'Sabarmati Ashram - Ahmedabad'),
(1, 'Kankaria Lake - Ahmedabad');
(1,'Sabarmati Ashram- Ahmedabad'),
(1,'Kankaria Lake- Ahmedabad'),
(1,'Sidi Saiyyed Mosque- Ahmedabad'),
(1,'Jama Masjid- Ahmedabad'),
(1,'Adalaj Stepwell- Ahmedabad'),
(1,'Sabarmati Riverfront- Ahmedabad'),
(1,'Bhadra Fort- Ahmedabad'),
(1,'Hutheesing Jain Temple- Ahmedabad'),
(1,'Science City- Ahmedabad'),
(1,'Law Garden- Ahmedabad'),
(1,'Manek Chowk- Ahmedabad'),
(1,'Calico Museum of Textiles- Ahmedabad'),
(1,'Vastrapur Lake- Ahmedabad'),
(1,'ISKCON Temple- Ahmedabad'),
(1,'Sardar Vallabhbhai Patel National Memorial- Ahmedabad');


INSERT INTO places (city_id, place_name) VALUES
(2, 'Surat Railway Station - surat'),
(2, 'Adajan -surat'),
(2, 'Vesu -surat'),
(2, 'Katargam -surat'),
(2, 'Dumas Beach -surat');
(2, 'Surat Railway Station - Surat'),
(2, 'Adajan - Surat'),
(2, 'Vesu - Surat'),
(2, 'Katargam - Surat'),
(2, 'Dumas Beach - Surat'),
(2, 'Surat Airport'),
(2, 'Gopi Talav'),
(2, 'Sarthana Nature Park & Zoo'),
(2, 'Chowk Bazaar'),
(2, 'VR Mall Surat'),
(2, 'Ambika Niketan Temple'),
(2, 'Jagadishchandra Bose Aquarium'),
(2, 'Dutch Garden'),
(2, 'ISKCON Temple Surat'),
(2, 'Magdalla Port'),
(2, 'Textile Market Ring Road'),
(2, 'Sarthana Jakatnaka'),
(2, 'Udhna Industrial Area'),
(2, 'Rander Road'),
(2, 'Parle Point');


INSERT INTO places (city_id, place_name) VALUES
(3, 'Vadodara Railway Station -Vadodara'),
(3, 'Alkapuri-Vadodara'),
(3, 'Gotri-Vadodara'),
(3, 'Laxmi Vilas Palace-Vadodara');
(3, 'Vadodara Railway Station - Vadodara'),
(3, 'Alkapuri - Vadodara'),
(3, 'Gotri - Vadodara'),
(3, 'Laxmi Vilas Palace - Vadodara'),
(3, 'Vadodara Airport'),
(3, 'Sayaji Garden (Kamati Baug)'),
(3, 'Kirti Mandir'),
(3, 'Maharaja Fateh Singh Museum'),
(3, 'Sursagar Lake'),
(3, 'Nyay Mandir'),
(3, 'EME Temple (Dakshinamurthy Temple)'),
(3, 'Mangal Bazaar'),
(3, 'Inorbit Mall Vadodara'),
(3, 'Eva Mall Vadodara'),
(3, 'Makarpura Palace'),
(3, 'Ajwa Water Park & Gardens'),
(3, 'Sindhrot Check Dam'),
(3, 'Kirti Stambh'),
(3, 'Vadodara Central Bus Stand'),
(3, 'Kala Ghoda Circle');

INSERT INTO places (city_id, place_name) VALUES
(4, 'Rajkot Junction Railway Station'),
(4, 'Rajkot Airport'),
(4, 'Kalawad Road'),
(4, 'Race Course Ground'),
(4, 'Aji Dam'),
(4, 'Nyari Dam'),
(4, 'Watson Museum'),
(4, 'Rotary Dolls Museum'),
(4, 'ISKCON Temple Rajkot'),
(4, 'Pradhyuman Zoological Park'),
(4, 'Kaba Gandhi No Delo'),
(4, 'Swaminarayan Temple Rajkot'),
(4, 'Mavdi Area'),
(4, 'Gondal Road'),
(4, 'Virpur Jalaram Mandir')
(4, 'Virpur'),
(4, 'Gondal'),
(4, 'Jetpur'),
(4, 'Dhoraji'),
(4, 'Upleta'),
(4, 'Paddhari'),
(4, 'Lodhika'),
(4, 'Jasdan'),
(4, 'Maliya'),
(4, 'Kuvadva'),
(4, 'Atkot'),
(4, 'Kotda Sangani');

-- Transport Hubs
(4, 'Rajkot Junction Railway Station'),
(4, 'Bhaktinagar Railway Station'),
(4, 'Rajkot Airport'),
(4, 'Rajkot Bus Stand'),

-- Main City Areas
(4, 'Kalawad Road'),
(4, 'Gondal Road'),
(4, 'Mavdi Area'),
(4, 'University Road'),
(4, '150 Feet Ring Road'),
(4, 'Kotecha Chowk'),
(4, 'Greenland Chowkdi'),

-- Heritage & Museums
(4, 'Watson Museum'),
(4, 'Kaba Gandhi No Delo'),
(4, 'Rashtriya Shala'),
(4, 'Rotary Dolls Museum'),

-- Lakes, Gardens & Dams
(4, 'Race Course Ground'),
(4, 'Aji Dam'),
(4, 'Nyari Dam'),
(4, 'Aji Riverfront'),
(4, 'Nyari River Garden'),
(4, 'Jubilee Garden'),

-- Temples & Religious Places
(4, 'ISKCON Temple Rajkot'),
(4, 'Swaminarayan Temple Rajkot'),
(4, 'Virpur Jalaram Mandir'),
(4, 'Trimandir Rajkot'),
(4, 'Hanuman Mandir Bedi'),
(4, 'Ashapura Temple'),
(4, 'Shivrajpur Temple'),

-- Zoos & Parks
(4, 'Pradhyuman Zoological Park'),
(4, 'Funworld Amusement Park'),
(4, 'Children Traffic Park'),

-- Shopping & Markets
(4, 'Crystal Mall Rajkot'),
(4, 'Reliance Market Rajkot'),
(4, 'Big Bazaar Rajkot'),
(4, 'Rani Tower Chowk'),
(4, 'Bangdi Bazaar'),
(4, 'Dhebar Road Market'),

-- Education & Industry
(4, 'Saurashtra University'),
(4, 'Marwadi University'),
(4, 'RK University'),
(4, 'Aji Industrial Area'),
(4, 'Shapar-Veraval Industrial Zone'),

-- Nearby Towns & Pilgrimage Spots
(4, 'Virpur'),
(4, 'Gondal'),
(4, 'Jetpur'),
(4, 'Dhoraji'),
(4, 'Upleta'),
(4, 'Paddhari'),
(4, 'Lodhika'),
(4, 'Jasdan'),
(4, 'Maliya'),
(4, 'Kuvadva'),
(4, 'Atkot'),
(4, 'Kotda Sangani');



INSERT INTO places (city_id, place_name) VALUES
(5, 'Bhavnagar Railway Station'),
(5, 'Bhavnagar Airport'),
(5, 'Ghogha Circle'),
(5, 'Takhteshwar Temple');
(5, 'Gandhi Smriti'),
(5, 'Victoria Park'),
(5, 'Nishkalank Mahadev Temple'),
(5, 'Barton Library'),
(5, 'Gaurishankar Lake'),
(5, 'Khodiad Mata Temple'),
(5, 'Shree Takhteshwar Temple'),
(5, 'Shree Swaminarayan Mandir'),
(5, 'Nilambag Palace'),
(5, 'Water Lock Gate'),
(5, 'Piram Bet Island'),
(5, 'Malnath Mahadev Temple'),
(5, 'Himalaya Mall Bhavnagar'),
(5, 'Lock Gate Garden'),
(5, 'Hill Drive Road'),
(5, 'Gangajalia Temple'),
(5, 'Bortalav Lake'),
(5, 'Trambak Falls'),
(5, 'Ghogha Beach'),
(5, 'Khodiyar Mandir');


INSERT INTO places (city_id, place_name) VALUES
(6, 'Jamnagar Railway Station'),
(6, 'Jamnagar Airport'),
(6, 'Digjam Circle'),
(6, 'Lakhota Lake');
(6, 'Pratap Vilas Palace - Jamnagar'),
(6, 'Lakhota Lake - Jamnagar'),
(6, 'Lakhota Museum - Jamnagar'),
(6, 'Bala Hanuman Temple - Jamnagar'),
(6, 'Ranmal Lake - Jamnagar'),
(6, 'Marine National Park - Jamnagar'),
(6, 'Khijadiya Bird Sanctuary - Jamnagar'),
(6, 'Pirotan Island - Jamnagar'),
(6, 'Bhujiyo Kotho - Jamnagar'),
(6, 'Solarium - Jamnagar'),
(6, 'Darbargadh Palace - Jamnagar'),
(6, 'Willingdon Crescent - Jamnagar'),
(6, 'Shivrajpur Beach - Jamnagar'),
(6, 'Adinath Jain Temple - Jamnagar'),
(6, 'Vardhman Shah Temple - Jamnagar'),
(6, 'Samrajya Bhavan - Jamnagar'),
(6, 'Khambhalida Caves - Jamnagar'),
(6, 'Khambhaliya Gate - Jamnagar'),
(6, 'Shopping at Chandi Bazaar - Jamnagar'),
(6, 'Balachadi Beach - Jamnagar');


INSERT INTO places (city_id, place_name) VALUES
(7, 'Junagadh Railway Station'),
(7, 'Girnar Gate'),
(7, 'Zanzarda Road'),
(7, 'Uparkot Fort'),
(7, 'Gir National Park');

INSERT INTO places (city_id, place_name) VALUES
(8, 'Gandhinagar Railway Station'),
(8, 'Infocity'),
(8, 'Akshardham Temple'),
(8, 'Mahatma Mandir');


-- Gandhinagar (10)
INSERT INTO places (city_id, place_name) VALUES
(10, 'Akshardham Temple - Gandhinagar'),
(10, 'Indroda Nature Park - Gandhinagar'),
(10, 'Sarita Udyan - Gandhinagar'),
(10, 'Children Park - Gandhinagar'),
(10, 'Mahatma Mandir - Gandhinagar'),
(10, 'Trimandir - Gandhinagar'),
(10, 'Capital Complex - Gandhinagar'),
(10, 'Swaminarayan Akshardham - Gandhinagar'),
(10, 'Fun World - Gandhinagar'),
(10, 'Vikram Sarabhai Planetarium - Gandhinagar'),
(10, 'Adalaj Stepwell - Gandhinagar'),
(10, 'Indroda Dinosaur & Fossil Park - Gandhinagar'),
(10, 'Gandhinagar Railway Station'),
(10, 'Gandhinagar Airport'),
(10, 'Children Park Gandhinagar'),
(10, 'Sarita Udyan Garden'),
(10, 'Capital Complex Gardens'),
(10, 'Akshardham Cultural Centre'),
(10, 'Mahatma Mandir Exhibition Hall'),
(10, 'Trimandir Meditation Center'),

-- Anand (11)
(11, 'Amul Dairy - Anand'),
(11, 'Sardar Patel Memorial - Anand'),
(11, 'Swaminarayan Mandir - Anand'),
(11, 'Vallabh Vidyanagar - Anand'),
(11, 'Ranchhodrai Dakor Temple (near Anand)'),
(11, 'Amul Museum - Anand'),
(11, 'BAPS Shri Swaminarayan Mandir - Anand'),
(11, 'Nandigram Dairy - Anand'),
(11, 'Vallabh Vidyanagar University - Anand'),
(11, 'Santram Mandir - Anand'),
(11, 'FloArt Gallery - Anand'),
(11, 'Anand Railway Station'),
(11, 'Anand Airport'),
(11, 'Shree Ranchhodrai Temple'),
(11, 'Dairy Museum - Anand'),
(11, 'Anand Botanical Garden'),
(11, 'Anand City Center Mall'),
(11, 'Amul Park - Anand'),
(11, 'Vallabh Vidya Heritage'),
(11, 'Swaminarayan Akshardham - Anand'),

-- Morbi (12)
(12, 'Mani Mandir - Morbi'),
(12, 'Ajanta Clock Tower - Morbi'),
(12, 'Julto Pul (Hanging Bridge) - Morbi'),
(12, 'Wellingdon Secretariat - Morbi'),
(12, 'Art Deco Palace - Morbi'),
(12, 'Morbi Palace - Morbi'),
(12, 'Swaminarayan Mandir - Morbi'),
(12, 'Morbi Railway Station'),
(12, 'Machhu Dam - Morbi'),
(12, 'Morbi Clock Tower'),
(12, 'Green Chowk - Morbi'),
(12, 'Morbi Bridge'),
(12, 'Khirasara Palace - Morbi'),
(12, 'Morbi Lake'),
(12, 'Little Rann of Kutch (near Morbi)'),
(12, 'Velavadar Blackbuck National Park (near Morbi)'),
(12, 'Pick Your Trail - Morbi'),
(12, 'Royal Oasis Heritage Hotel'),
(12, 'Morbi Botanical Garden'),
(12, 'Morbi City Center Mall'),

-- Mehsana (13)
(13, 'Sun Temple Modhera (near Mehsana)'),
(13, 'Shanku’s Water Park - Mehsana'),
(13, 'Bahuchar Mata Temple - Mehsana'),
(13, 'Patan Patola Heritage (near Mehsana)'),
(13, 'Dudhsagar Dairy - Mehsana'),
(13, 'Thol Lake Bird Sanctuary'),
(13, 'Vadnagar Temples'),
(13, 'Taranga Hills'),
(13, 'Modhera Stepwell'),
(13, 'Simandhar Swami Temple'),
(13, 'Dharoi Dam'),
(13, 'Sharmistha Talav'),
(13, 'Kirti Toran'),
(13, 'Sun Temple Modhera Dance Festival'),
(13, 'Mehsana Railway Station'),
(13, 'Mehsana Airport'),
(13, 'Mehsana City Center Mall'),
(13, 'Mehsana Botanical Garden'),
(13, 'Mehsana Lake'),
(13, 'Shanku Fun Park'),

-- Bhuj (14)
(14, 'Aina Mahal - Bhuj'),
(14, 'Prag Mahal - Bhuj'),
(14, 'Hamirsar Lake - Bhuj'),
(14, 'Kutch Museum - Bhuj'),
(14, 'Bhujodi Handicraft Village - Bhuj'),
(14, 'Bhuj Railway Station'),
(14, 'Bhuj Airport'),
(14, 'Bhuj City Center Mall'),
(14, 'Bhuj Lake'),
(14, 'Bhuj Botanical Garden'),
(14, 'Bhuj Clock Tower'),
(14, 'Bhuj Palace'),
(14, 'Bhuj Fort'),
(14, 'Bhuj Jain Temples'),
(14, 'Aina Mahal Palace Museum'),
(14, 'Prag Mahal Light Show'),
(14, 'Hamirsar Lake Park'),
(14, 'Kutch Museum Art Gallery'),
(14, 'Bhujodi Weaver Village'),
(14, 'Swaminarayan Mandir - Bhuj');


INSERT INTO villages (village_name, district_name) VALUES
('Hodka', 'Kutch'),              -- White Rann tourism
('Dhordo', 'Kutch'),             -- Rann Utsav venue
('Mandvi', 'Kutch'),             -- Coastal heritage
('Sidhpur', 'Patan'),            -- Famous for temples
('Modhera', 'Mehsana'),          -- Sun Temple village
('Zanzari', 'Dehgam'),           -- Zanzari Waterfalls
('Adalaj', 'Gandhinagar'),       -- Stepwell village
('Pirotan', 'Jamnagar'),         -- Marine national park
('Lothal', 'Ahmedabad'),         -- Indus Valley site
('Dholavira', 'Kutch');          -- UNESCO heritage site
INSERT INTO villages (village_name, district_name) VALUES
-- Kutch
('Hodka', 'Kutch'),
('Dhordo', 'Kutch'),
('Mandvi', 'Kutch'),
('Bhirandiyara', 'Kutch'),
('Dholavira', 'Kutch'),
('Lakhpat', 'Kutch'),
('Naliya', 'Kutch'),
('Vighakot', 'Kutch'),
('Banni', 'Kutch'),
('Tera', 'Kutch'),
('Kanmer', 'Kutch'),
('Mothala', 'Kutch'),
('Bhujodi', 'Kutch'),
('Gandhidham', 'Kutch'),
('Adesar', 'Kutch'),

-- Patan
('Sidhpur', 'Patan'),
('Harij', 'Patan'),
('Chanasma', 'Patan'),
('Patan Village', 'Patan'),
('Radhanpur', 'Patan'),
('Sundarpur', 'Patan'),
('Sangrampur', 'Patan'),
('Ambaji', 'Patan'),

-- Mehsana
('Modhera', 'Mehsana'),
('Kheralu', 'Mehsana'),
('Unjha', 'Mehsana'),
('Vadnagar', 'Mehsana'),
('Becharaji', 'Mehsana'),
('Thol', 'Mehsana'),
('Bahucharaji', 'Mehsana'),
('Paliyad', 'Mehsana'),
('Kaloli', 'Mehsana'),
('Chorasi', 'Mehsana'),

-- Gandhinagar
('Adalaj', 'Gandhinagar'),
('Kalol', 'Gandhinagar'),
('Mansa', 'Gandhinagar'),
('Dehgam', 'Gandhinagar'),
('Gandhinagar Village', 'Gandhinagar'),
('Vasan', 'Gandhinagar'),
('Bhadiyad', 'Gandhinagar'),
('Chhatral', 'Gandhinagar'),
('Motera', 'Gandhinagar'),
('Vallabh Vidyanagar', 'Gandhinagar'),

-- Jamnagar
('Pirotan', 'Jamnagar'),
('Jodiya', 'Jamnagar'),
('Dhrol', 'Jamnagar'),
('Khambhalia', 'Jamnagar'),
('Lalpur', 'Jamnagar'),
('Rajkot Road', 'Jamnagar'),
('Mundra', 'Jamnagar'),
('Kalavad', 'Jamnagar'),
('Ranjit Nagar', 'Jamnagar'),
('Nawanagar', 'Jamnagar'),

-- Bhavnagar
('Ghogha', 'Bhavnagar'),
('Sihor', 'Bhavnagar'),
('Palitana', 'Bhavnagar'),
('Vartej', 'Bhavnagar'),
('Talaja', 'Bhavnagar'),
('Bhavnagar Village', 'Bhavnagar'),
('Ghogha Fort', 'Bhavnagar'),
('Velavadar', 'Bhavnagar'),
('Dholera', 'Bhavnagar'),
('Bhavnagar Coast', 'Bhavnagar'),

-- Rajkot
('Gondal', 'Rajkot'),
('Jetpur', 'Rajkot'),
('Dhoraji', 'Rajkot'),
('Kotda Sangani', 'Rajkot'),
('Upleta', 'Rajkot'),
('Rajkot Village', 'Rajkot'),
('Nyari', 'Rajkot'),
('Kalawad', 'Rajkot'),
('Race Course Ground', 'Rajkot'),
('Aji Dam Village', 'Rajkot'),

-- Junagadh
('Vanthali', 'Junagadh'),
('Bhesan', 'Junagadh'),
('Mendarda', 'Junagadh'),
('Keshod', 'Junagadh'),
('Visavadar', 'Junagadh'),
('Junagadh Village', 'Junagadh'),
('Girnar Base', 'Junagadh'),
('Zanzarda', 'Junagadh'),
('Uparkot', 'Junagadh'),
('Junagadh Fort Area', 'Junagadh'),

-- Vadodara
('Padra', 'Vadodara'),
('Karjan', 'Vadodara'),
('Savli', 'Vadodara'),
('Sinor', 'Vadodara'),
('Chhota Udepur', 'Vadodara'),
('Vadodara Village', 'Vadodara'),
('Sayaji Baug', 'Vadodara'),
('Laxmi Vilas Palace Area', 'Vadodara'),
('EME Temple Area', 'Vadodara'),
('Baroda Museum Area', 'Vadodara'),

-- Ahmedabad
('Lothal', 'Ahmedabad'),
('Detroj', 'Ahmedabad'),
('Dholka', 'Ahmedabad'),
('Sanand', 'Ahmedabad'),
('Mandali', 'Ahmedabad'),
('Adalaj', 'Ahmedabad'),
('Viramgam', 'Ahmedabad'),
('Bavla', 'Ahmedabad'),
('Sarkhej', 'Ahmedabad'),
('Naroda', 'Ahmedabad'),

-- Valsad
('Tithal', 'Valsad'),
('Pardi', 'Valsad'),
('Umargam', 'Valsad'),
('Vapi', 'Valsad'),
('Khergam', 'Valsad'),
('Valsad Village', 'Valsad'),
('Parnera', 'Valsad'),
('Dharampur', 'Valsad'),
('Shirpur', 'Valsad'),
('Vansda', 'Valsad'),

-- Navsari
('Dandi', 'Navsari'),
('Jalalpore', 'Navsari'),
('Gandevi', 'Navsari'),
('Chikhli', 'Navsari'),
('Mahuva', 'Navsari'),
('Navsari Village', 'Navsari'),
('Unai', 'Navsari'),
('Ajmalgadh', 'Navsari'),
('Andheshwar', 'Navsari'),
('Navsari Town Area', 'Navsari'),

-- Porbandar
('Kirti Mandir Village', 'Porbandar'),
('Chowpati', 'Porbandar'),
('Sudama Mandir', 'Porbandar'),
('Porbandar Bird Sanctuary', 'Porbandar'),
('Barda Hills', 'Porbandar'),
('Porbandar Village', 'Porbandar'),
('Porbandar Coast', 'Porbandar'),
('Porbandar Fort Area', 'Porbandar'),
('Porbandar Beach', 'Porbandar'),
('Porbandar City Area', 'Porbandar'),

-- Veraval
('Somnath Temple Village', 'Veraval'),
('Somnath Beach', 'Veraval'),
('Bhalka Tirth', 'Veraval'),
('Prabhas Patan', 'Veraval'),
('Triveni Sangam', 'Veraval'),
('Veraval Village', 'Veraval'),
('Veraval Coast', 'Veraval'),
('Veraval Fort Area', 'Veraval'),
('Veraval Town', 'Veraval'),
('Veraval Market', 'Veraval'),

-- Surendranagar
('Chamunda Mata Village', 'Surendranagar'),
('Muli', 'Surendranagar'),
('Wadhwan', 'Surendranagar'),
('Rajkot Circle', 'Surendranagar'),
('Sankheshwar', 'Surendranagar'),
('Surendranagar Village', 'Surendranagar'),
('Dhrangadhra', 'Surendranagar'),
('Lakhtar', 'Surendranagar'),
('Surendranagar Fort', 'Surendranagar'),
('Chotila Village', 'Surendranagar'),

-- Patan
('Rani ki Vav Area', 'Patan'),
('Sahastra Ling Talav', 'Patan'),
('Patola Heritage Village', 'Patan'),
('Jain Temples - Patan', 'Patan'),
('Hemachandracharya University Area', 'Patan'),
('Patan Village', 'Patan'),
('Sidhpur Village', 'Patan'),
('Patan Fort Area', 'Patan'),
('Patola Weaving Village', 'Patan'),
('Patan Market Area', 'Patan'),

-- Nadiad
('Santram Mandir', 'Nadiad'),
('Swaminarayan Mandir', 'Nadiad'),
('Mai Mandir', 'Nadiad'),
('Dharmaj Village', 'Nadiad'),
('FloArt Gallery', 'Nadiad'),
('Nadiad Village', 'Nadiad'),
('Petlad', 'Nadiad'),
('Vasna', 'Nadiad'),
('Kheda', 'Nadiad'),
('Nadiad Town Center', 'Nadiad'),

-- Dahod
('Ratanmahal Sloth Bear Sanctuary', 'Dahod'),
('Jain Mandir', 'Dahod'),
('Kadana Dam', 'Dahod'),
('Bohra Masjid', 'Dahod'),
('Hathnimata Waterfall', 'Dahod'),
('Dahod Village', 'Dahod'),
('Jhalod', 'Dahod'),
('Limkheda', 'Dahod'),
('Devgadh Baria', 'Dahod'),
('Dahod Town Center', 'Dahod');



-- Login Table
CREATE TABLE login (
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Oneway Table
CREATE TABLE oneway (
    user_pickup VARCHAR(255) NOT NULL,
    user_drop VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL
);

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



CREATE TABLE cabs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cab_name VARCHAR(100) NOT NULL,
    cab_type VARCHAR(50) NOT NULL,   -- Sedan, SUV, etc.
    capacity INT NOT NULL,           -- Seats
    price_per_km DECIMAL(10,2) NOT NULL,
    cab_number VARCHAR(20)UNIQUE NOT NULL,
    driver_name VARCHAR(40)NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table (when user books a cab)
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cab_id INT NOT NULL,
    trip_type ENUM('oneway','roundtrip','local','airport') NOT NULL,
    pickup VARCHAR(150) NOT NULL,
    drop_location VARCHAR(150),
    booking_date DATE NOT NULL,
    journey_time TIME,
    name VARCHAR(150),
    phone VARCHAR(15) NOT NULL,
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (cab_id) REFERENCES cabs(id) ON DELETE CASCADE
);




CREATE TABLE   booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    cab_id INT,
    fare DECIMAL(10,2) DEFAULT 0.00,
    waiting_charges DECIMAL(10,2) DEFAULT 0.00,
    status VARCHAR(50) DEFAULT 'pending',
    payment_status ENUM('pending','paid') DEFAULT 'pending',
    payment_method VARCHAR(50),
    transaction_id VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE  system_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    ALTER TABLE system_users ADD COLUMN role VARCHAR(50) NOT NULL DEFAULT 'user';
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE airports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  airport_name VARCHAR(255) NOT NULL,
  city VARCHAR(100) NOT NULL
);

INSERT INTO airports (airport_name, city) VALUES
('Sardar Vallabhbhai Patel International Airport', 'Ahmedabad'),
('Surat International Airport', 'Surat'),
('Vadodara Airport', 'Vadodara'),
('Rajkot International Airport', 'Rajkot'),
('Jamnagar Airport', 'Jamnagar'),
('Bhavnagar Airport', 'Bhavnagar'),
('Porbandar Airport', 'Porbandar'),
('Bhuj Airport (Shyamji Krishna Verma Airport)', 'Bhuj'),
('Kandla Airport', 'Kandla'),
('Keshod Airport', 'Keshod');


CREATE TABLE cab (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'available'
);

CREATE TABLE drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL UNIQUE,
    license_no VARCHAR(50) NOT NULL UNIQUE,
     status VARCHAR(20) NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE final_booking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cab_id INT,
  name VARCHAR(100),
  phone VARCHAR(20),
  pickup VARCHAR(255),
  drop_location VARCHAR(255),
  cab_type VARCHAR(50),
  transmission VARCHAR(20),
  driving_option VARCHAR(20),
  booking_date DATE,
  time TIME
);


CREATE TABLE  available_cab (
  id INT(11) NOT NULL AUTO_INCREMENT,
  cab_number VARCHAR(100) NOT NULL,
  cab_type VARCHAR(100) NOT NULL,
  cab_image VARCHAR(255) DEFAULT NULL,
  description TEXT NOT NULL,
  per_km DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
)