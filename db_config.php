<?php
//step 1 : create connection
$con = mysqli_connect("localhost", "root", "");



// step 2 : create database
// $create_db = "create database Perfume_palace";

// if(mysqli_query($con , $create_db)){
//     echo "Database Created" ;
// }else
// {
//     echo "Error in creating Database" ;
// }


// step 3 : select database
try {
    mysqli_select_db($con, "Perfume_palace");
} catch (Exception $e) {
    echo "Error in connecting with Database: " . $e->getMessage();
}


// step 4 : create table


// contact_messages

// $create_table = " CREATE TABLE contact_messages (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(100) NOT NULL,
//     email VARCHAR(100) NOT NULL,
//     message TEXT NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )";

// if (mysqli_query($con , $create_table)){
//     echo "Table Created";
// }else{
//     echo "Error in Creating Table: " . mysqli_error($con);
// }


// $sql = "INSERT INTO contact_messages (name, email, message) VALUES 
//     ('Amit Patel', 'amit.p@gmail.com', 'I need more information about your services.'),
//     ('Priya Sharma', 'priya.s@yahoo.com', 'Could you please send me a quote?'),
//     ('Rahul Mehta', 'rahul.m@outlook.com', 'Do you offer any discounts for students?'),
//     ('Sneha Joshi', 'sneha.j@icloud.com', 'The website is working perfectly. Great job!'),
//     ('Vicky Shah', 'vicky.s@gmail.com', 'I am facing login issues on my account.'),
//     ('Anjali Nair', 'anjali.n@hotmail.com', 'Can we schedule a meeting for tomorrow?'),
//     ('Darshan Trivedi', 'darshan.t@gmail.com', 'Is this service available in Ahmedabad?'),
//     ('Mira Desai', 'mira.d@yahoo.com', 'I would like to partner with your brand.'),
//     ('Rohan Gupta', 'rohan.g@protonmail.com', 'Please update my contact number in your records.'),
//     ('Pooja Vyas', 'pooja.v@gmail.com', 'Your customer support was very helpful.'),
//     ('Karan Malhotra', 'karan.m@live.com', 'Sent a payment but did not receive a receipt.'),
//     ('Neha Panchal', 'neha.p@rediffmail.com', 'I am interested in the job opening for developer.'),
//     ('Suresh Rathod', 'suresh.r@gmail.com', 'The delivery was on time. Thank you!'),
//     ('Tisha Kapoor', 'tisha.k@gmail.com', 'Can I change my subscription plan?'),
//     ('Hardik Pandya', 'hardik.p@yahoo.com', 'Query regarding the new API documentation.')";

// if (mysqli_query($con, $sql)) {
//     echo "15 Contact messages inserted successfully!";
// } else {
//     echo "Error: " . mysqli_error($con);
// }






//users


//  $create_table = "CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, 
//     name VARCHAR(50) NOT NULL, 
//     email VARCHAR(100) NOT NULL UNIQUE, 
//     dob DATE NOT NULL,
//     city VARCHAR(100) NOT NULL,
//     address TEXT NOT NULL,
//     password VARCHAR(255) NOT NULL, 
//     role varchar(20) NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//     image VARCHAR(255) NOT NULL,
//     status ENUM('active', 'inactive') DEFAULT 'active'

// )";
//  if (mysqli_query($con , $create_table)){ 
//     echo "Table Created"; 
// }else{ 
//     echo "Error in Creating Table"; 
// } 


// $sql = "INSERT INTO users (name, email, dob, city, address, password, role, image, status) VALUES
// ('Aarav Patel', 'aarav@example.com', '1995-05-15', 'Ahmedabad', '101, Skyline Apartments, Satellite', 'pass123', 'admin', 'aarav.jpg', 'active'),
// ('Ishani Shah', 'ishani@example.com', '1998-08-22', 'Surat', 'B-52, Twin Towers, Adajan', 'pass123', 'user', 'ishani.png', 'active'),
// ('Rohan Mehta', 'rohan@example.com', '1990-12-01', 'Rajkot', 'Plot 45, Green City, Kalavad Road', 'pass123', 'user', 'rohan.jpg', 'inactive'),
// ('Priya Zala', 'priya@example.com', '1993-03-10', 'Vadodara', '78, Shanti Nagar, Alkapuri', 'pass123', 'user', 'priya.jpg', 'active'),
// ('Karan Joshi', 'karan@example.com', '1988-11-25', 'Bhavnagar', '12, Nilkanth Society', 'pass123', 'admin', 'karan.jpg', 'active'),
// ('Meera Varma', 'meera@example.com', '2000-01-05', 'Jamnagar', 'Row House 4, Park View', 'pass123', 'user', 'meera.png', 'active'),
// ('Siddharth Rao', 'sid@example.com', '1992-07-18', 'Gandhinagar', 'Sector 21, Block G', 'pass123', 'user', 'sid.jpg', 'inactive'),
// ('Anjali Desai', 'anjali@example.com', '1996-09-30', 'Junagadh', 'Near Talav, MG Road', 'pass123', 'user', 'anjali.jpg', 'active'),
// ('Vikram Singh', 'vikram@example.com', '1985-04-12', 'Anand', '22, Amul Dairy Road', 'pass123', 'user', 'vikram.png', 'active'),
// ('Sneha Gadhavi', 'sneha@example.com', '1997-06-21', 'Bhuj', 'Kutch Villa, Station Road', 'pass123', 'user', 'sneha.jpg', 'active'),
// ('Rahul Sharma', 'rahul@example.com', '1994-02-14', 'Ahmedabad', 'C-904, Apple Heights', 'pass123', 'user', 'rahul.jpg', 'active'),
// ('Diya Mistry', 'diya@example.com', '1999-10-08', 'Surat', 'G-12, Royal Residency', 'pass123', 'user', 'diya.png', 'inactive')";


// if (mysqli_query($con, $sql)) {
//     echo "15 Different records inserted successfully!";
// } else {
//     echo "Error: " . mysqli_error($con);
// }




//shop 

//  $create_table = "CREATE TABLE products (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(100) NOT NULL,
//     price INT NOT NULL,
//     image_url VARCHAR(255) NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )";
//  if (mysqli_query($con , $create_table)){ 
//     echo "Table Created"; 
// }else{ 
//     echo "Error in Creating Table"; 
// } 

// $sql = "INSERT INTO products (name, price, image_url) VALUES 
//     ('Black', 1250, 'images/black.jpg'),
//     ('Coco Mademoiselle', 1500, 'images/coco.avif'),
//     ('Dior Sauvage', 2200, 'images/today.webp'),
//     ('Chloe', 1900, 'images/chloe.avif'),
//     ('Rada', 1500, 'images/rada.avif'),
//     ('EXY Beauty', 1100, 'images/EYXBeauty.jpg'),
//     ('Blue Chanel', 1850, 'images/blue_channel.avif'),
//     ('Tom Ford Black Orchid', 1780, 'images/tom_ford.avif'),
//     ('You', 1650, 'images/you.avif'),
//     ('CoCo', 1350, 'images/coco11.avif'),
//     ('Zara', 2920, 'images/zara.avif'),
//     ('Week End', 1700, 'images/weekend.avif')";


// if (mysqli_query($con, $sql)) {
//     echo "15 Perfume records inserted successfully!";
// } else {
//     echo "Error: " . mysqli_error($con);
// }



// $create_table = "CREATE TABLE about_content (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     section_title VARCHAR(255) NOT NULL,
//     section_text TEXT NOT NULL
// )";

//  if (mysqli_query($con , $create_table)){ 
//     echo "Table Created"; 
// }else{ 
//     echo "Error in Creating Table"; 
// } 

// $sql = "INSERT INTO about_content (section_title, section_text) VALUES 
// ('About Perfume Palace 🌸', ' Where luxury fragrances meet elegance, passion, and trust.'),
// ('Our Story', 'Perfume Palace was founded with a simple dream – to make luxury fragrances accessible to everyone.
//           What started as a small passion for fine scents has grown into a trusted destination for perfume lovers.
//           We believe that fragrance is not just a product, but a powerful way to express personality, mood, and style.'),
// ('Who We Are', 'We are a team of fragrance enthusiasts dedicated to curating premium perfumes for men and women.
//           Our collections are inspired by global trends, timeless classics, and modern elegance.
//           Every product we offer is carefully selected to ensure quality, authenticity, and long-lasting impressions.'),
          
// ('Our Vision & Mission', 'Our vision is to become India’s most loved perfume brand by combining quality, affordability, and trust.
//           Our mission is to deliver unforgettable fragrance experiences that make you feel confident, stylish,
//           and unique every day.'),
// ('Our Promise', ' At Perfume Palace, we promise 100% authentic products, premium packaging, and complete customer satisfaction.
//           Your trust means everything to us, and we strive to exceed your expectations with every order.')";


// if (mysqli_query($con, $sql)) {
//     echo "15 Perfume records inserted successfully!";
// } else {
//     echo "Error: " . mysqli_error($con);
// }
