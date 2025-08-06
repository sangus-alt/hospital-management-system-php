-- Hospital Management System Database Schema

-- Enable UUID generation
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Create database tables

-- PATIENTS MODULE
CREATE TABLE IF NOT EXISTS departments (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS patients (
    id SERIAL PRIMARY KEY,
    unique_id VARCHAR(100) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    gender VARCHAR(10),
    date_of_birth DATE NOT NULL,
    nationality VARCHAR(50),
    id_type VARCHAR(50),
    id_number VARCHAR(50),
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    photo_path VARCHAR(255),
    department_id INTEGER REFERENCES departments(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CONSULTATION MODULE
CREATE TABLE IF NOT EXISTS consultations (
    id SERIAL PRIMARY KEY,
    patient_id INTEGER REFERENCES patients(id) NOT NULL,
    doctor_id INTEGER NOT NULL,
    consultation_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    chief_complaint TEXT,
    symptoms TEXT,
    diagnosis TEXT,
    treatment TEXT,
    notes TEXT,
    status VARCHAR(20) DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- LIMS MODULE
CREATE TABLE IF NOT EXISTS lab_tests (
    id SERIAL PRIMARY KEY,
    test_code VARCHAR(20) NOT NULL UNIQUE,
    test_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    normal_ranges TEXT,
    units VARCHAR(50),
    category_id INTEGER,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lab_requests (
    id SERIAL PRIMARY KEY,
    request_id VARCHAR(50) NOT NULL UNIQUE,
    patient_id INTEGER REFERENCES patients(id) NOT NULL,
    doctor_id INTEGER NOT NULL,
    request_date DATE NOT NULL,
    sample_collection_time TIMESTAMP,
    priority VARCHAR(20) DEFAULT 'NORMAL',
    status VARCHAR(20) DEFAULT 'PENDING',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lab_request_tests (
    id SERIAL PRIMARY KEY,
    lab_request_id INTEGER REFERENCES lab_requests(id) NOT NULL,
    test_id INTEGER REFERENCES lab_tests(id) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lab_results (
    id SERIAL PRIMARY KEY,
    lab_request_id INTEGER REFERENCES lab_requests(id) NOT NULL,
    test_id INTEGER REFERENCES lab_tests(id) NOT NULL,
    result TEXT,
    units VARCHAR(50),
    reference_range VARCHAR(100),
    interpretation TEXT,
    performed_by INTEGER NOT NULL,
    verified_by INTEGER,
    result_date TIMESTAMP NOT NULL,
    status VARCHAR(20) DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ASSURANCE MODULE
CREATE TABLE IF NOT EXISTS assurances (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    contact_person VARCHAR(100),
    coverage_percentage INTEGER DEFAULT 0,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS patient_assurances (
    id SERIAL PRIMARY KEY,
    patient_id INTEGER REFERENCES patients(id) NOT NULL,
    assurance_id INTEGER REFERENCES assurances(id) NOT NULL,
    policy_number VARCHAR(100) NOT NULL,
    coverage_percentage INTEGER,
    start_date DATE NOT NULL,
    end_date DATE,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FACTURATION MODULE
CREATE TABLE IF NOT EXISTS invoices (
    id SERIAL PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    patient_id INTEGER REFERENCES patients(id) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(5, 2) DEFAULT 0,
    tax DECIMAL(5, 2) DEFAULT 0,
    insurance_amount DECIMAL(10, 2) DEFAULT 0,
    patient_amount DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(20) DEFAULT 'PENDING',
    invoice_date DATE NOT NULL,
    due_date DATE,
    notes TEXT,
    created_by INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS invoice_items (
    id SERIAL PRIMARY KEY,
    invoice_id INTEGER REFERENCES invoices(id) NOT NULL,
    item_type VARCHAR(50) NOT NULL,
    item_id INTEGER NOT NULL,
    description TEXT,
    quantity INTEGER NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- QUEUE MODULE
CREATE TABLE IF NOT EXISTS queue_tickets (
    id SERIAL PRIMARY KEY,
    ticket_number VARCHAR(20) NOT NULL UNIQUE,
    patient_id INTEGER REFERENCES patients(id) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    priority VARCHAR(20) DEFAULT 'NORMAL',
    status VARCHAR(20) DEFAULT 'WAITING',
    issue_time TIMESTAMP NOT NULL,
    start_time TIMESTAMP,
    end_time TIMESTAMP,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS service_points (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    service_type VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'ACTIVE',
    current_ticket VARCHAR(20),
    assigned_user_id INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert some initial data for testing

-- Departments
INSERT INTO departments (name, code, description) VALUES
('General Medicine', 'GEN-MED', 'General medical consultations and primary care'),
('Pediatrics', 'PED', 'Medical care for children'),
('Cardiology', 'CARDIO', 'Heart-related issues and treatments'),
('Orthopedics', 'ORTHO', 'Bone and joint treatments');

-- Service Points
INSERT INTO service_points (name, code, service_type, status) VALUES
('Reception Desk', 'RECEPT-1', 'REGISTRATION', 'ACTIVE'),
('Triage Counter', 'TRIAGE-1', 'TRIAGE', 'ACTIVE'),
('Consultation Room 1', 'CONSULT-1', 'CONSULTATION', 'ACTIVE'),
('Consultation Room 2', 'CONSULT-2', 'CONSULTATION', 'ACTIVE'),
('Lab Sample Collection', 'LAB-1', 'LAB', 'ACTIVE'),
('Pharmacy Counter', 'PHARM-1', 'PHARMACY', 'ACTIVE'),
('Cashier', 'CASH-1', 'CASHIER', 'ACTIVE');

-- Lab Tests
INSERT INTO lab_tests (test_code, test_name, description, price, normal_ranges, units, category_id, active) VALUES
('CBC', 'Complete Blood Count', 'Full blood cell analysis', 25.00, NULL, NULL, 1, TRUE),
('FBS', 'Fasting Blood Sugar', 'Blood glucose test', 15.00, '70-100', 'mg/dL', 1, TRUE),
('LFT', 'Liver Function Test', 'Liver enzyme panel', 35.00, NULL, NULL, 1, TRUE),
('CRP', 'C-Reactive Protein', 'Inflammation marker', 20.00, '< 10', 'mg/L', 1, TRUE);

-- Assurances
INSERT INTO assurances (name, code, address, phone, email, coverage_percentage, active) VALUES
('National Health Insurance', 'NHI', '123 Main St, Capital City', '123-456-7890', 'info@nhi.gov', 80, TRUE),
('MediCare Insurance', 'MCI', '456 Oak Ave, Business District', '987-654-3210', 'contact@medicare.com', 70, TRUE),
('Corporate Health Plan', 'CHP', '789 Corporate Blvd, Downtown', '555-123-4567', 'support@chp.org', 90, TRUE);