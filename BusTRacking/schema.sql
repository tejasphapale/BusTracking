-- Drop old tables
DROP TABLE IF EXISTS bus_locations CASCADE;
DROP TABLE IF EXISTS buses CASCADE;

-- Master table for buses
CREATE TABLE buses (
    id SERIAL PRIMARY KEY,
    bus_code VARCHAR(50) UNIQUE NOT NULL,   -- e.g. "MH12-BUS23"
    driver_name VARCHAR(100),
    route_name VARCHAR(100)
);

-- Tracking logs
CREATE TABLE bus_locations (
    id SERIAL PRIMARY KEY,
    bus_id INT NOT NULL,
    latitude DOUBLE PRECISION NOT NULL,
    longitude DOUBLE PRECISION NOT NULL,
    tracked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
);
ALTER TABLE buses
ADD COLUMN source VARCHAR(100),
ADD COLUMN destination VARCHAR(100);

INSERT INTO buses (bus_code, driver_name, route_name, source, destination)
VALUES
('MH12-BUS01', 'Ramesh Pawar', 'Sangamner → Chandapuri', 'Sangamner', 'Chandapuri'),
('MH12-BUS02', 'Suresh Patil', 'Pune → Nashik', 'Pune', 'Nashik'),
('MH12-BUS03', 'Amit Joshi', 'Ahmednagar → Aurangabad', 'Ahmednagar', 'Aurangabad'),
('MH12-BUS04', 'Kiran Deshmukh', 'Mumbai → Sangamner', 'Mumbai', 'Sangamner');

