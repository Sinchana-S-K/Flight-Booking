create database flight;

use flight;

create table flights (flighted int auto_increment primary key, airline varchar(50) not null, source varchar(50) not null, destination varchar(50), departuretime datetime, arrivaltime datetime, seatsavailable int, price decimal (10,2));

insert into flights(airline, source, destination, departuretime, arrivaltime, seatsavailable, price) values ('Indigo', 'Bangalore', 'Mumbai', '2025-09-25 09:30:00', '2025-09-25 11:45:00', 120, 4500.00),
('Air India', 'Delhi', 'Chennai', '2025-09-26 14:00:00', '2025-09-26 17:30:00', 80, 5500.00), ('SpiceJet', 'Mumbai', 'Goa', '2025-09-27 07:15:00', '2025-09-27 08:45:00', 60, 3000.00), ('Vistara', 'Hyderabad', 'Kolkata', '2025-09-28 16:30:00', '2025-09-28 19:10:00', 50, 6200.00),
('Akasa Air', 'Bengaluru', 'Delhi', '2025-09-29 06:00:00', '2025-09-29 08:30:00', 100, 4900.00);

