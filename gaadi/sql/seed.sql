INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Gaadi Experts'),
('site_tagline', 'Bank & Insurance Vehicle Auctions'),
('timezone', 'Asia/Kolkata'),
('currency', 'INR'),
('support_phone', '+91-9310083800'),
('support_email', 'auction@gaadiexperts.com'),
('support_address', 'Unit no.373, 3rd floor, Aggarwal Cyber Plaza 2, Netaji Subhash Place, Pitampura, New Delhi-110034'),
('brand_orange', '#e30613'),
('header_dark', '#0a0a0a')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO states (name, zone, code) VALUES
('Maharashtra', 'West', 'MH'),
('Gujarat', 'West', 'GJ'),
('Karnataka', 'South', 'KA'),
('Tamil Nadu', 'South', 'TN'),
('Kerala', 'South', 'KL'),
('Telangana', 'South', 'TS'),
('Andhra Pradesh', 'South', 'AP'),
('Delhi', 'North', 'DL'),
('Haryana', 'North', 'HR'),
('Punjab', 'North', 'PB'),
('Rajasthan', 'North', 'RJ'),
('Uttar Pradesh', 'North', 'UP'),
('West Bengal', 'East', 'WB'),
('Bihar', 'East', 'BR'),
('Odisha', 'East', 'OD'),
('Madhya Pradesh', 'Central', 'MP'),
('Chhattisgarh', 'Central', 'CG'),
('Assam', 'East', 'AS'),
('Jharkhand', 'East', 'JH'),
('Goa', 'West', 'GA')
ON DUPLICATE KEY UPDATE zone = VALUES(zone);

INSERT INTO cities (state_id, name)
SELECT s.id, c.name FROM states s
JOIN (
  SELECT 'Maharashtra' st, 'Mumbai' name UNION ALL
  SELECT 'Maharashtra', 'Pune' UNION ALL
  SELECT 'Maharashtra', 'Nagpur' UNION ALL
  SELECT 'Maharashtra', 'Kolhapur' UNION ALL
  SELECT 'Maharashtra', 'Nashik' UNION ALL
  SELECT 'Gujarat', 'Ahmedabad' UNION ALL
  SELECT 'Gujarat', 'Surat' UNION ALL
  SELECT 'Gujarat', 'Vadodara' UNION ALL
  SELECT 'Karnataka', 'Bengaluru' UNION ALL
  SELECT 'Karnataka', 'Mysuru' UNION ALL
  SELECT 'Karnataka', 'Mangaluru' UNION ALL
  SELECT 'Tamil Nadu', 'Chennai' UNION ALL
  SELECT 'Tamil Nadu', 'Coimbatore' UNION ALL
  SELECT 'Kerala', 'Kochi' UNION ALL
  SELECT 'Kerala', 'Kannur' UNION ALL
  SELECT 'Telangana', 'Hyderabad' UNION ALL
  SELECT 'Delhi', 'New Delhi' UNION ALL
  SELECT 'Haryana', 'Gurugram' UNION ALL
  SELECT 'Rajasthan', 'Jaipur' UNION ALL
  SELECT 'West Bengal', 'Kolkata' UNION ALL
  SELECT 'Uttar Pradesh', 'Lucknow' UNION ALL
  SELECT 'Uttar Pradesh', 'Noida' UNION ALL
  SELECT 'Madhya Pradesh', 'Indore' UNION ALL
  SELECT 'Madhya Pradesh', 'Bhopal' UNION ALL
  SELECT 'Goa', 'Panaji'
) c ON c.st = s.name
WHERE NOT EXISTS (SELECT 1 FROM cities x WHERE x.state_id = s.id AND x.name = c.name);

INSERT INTO mmv (make, model, variant, vehicle_type) VALUES
('Maruti', 'Swift', 'VXI', 'Car'),
('Maruti', 'Wagon R', 'LXI', 'Car'),
('Hyundai', 'Creta', '1.5 CRDI MT S(O)', 'Car'),
('Hyundai', 'i20', 'Sportz', 'Car'),
('Honda', 'City', 'VX', 'Car'),
('Toyota', 'Innova', 'Crysta GX', 'Car'),
('Mahindra', 'Bolero', 'Pik UP FB CBC PS 1.7 T XL', 'Commercial Vehicle'),
('Mahindra', 'XUV500', 'W8', 'Car'),
('Tata', 'Nexon', 'XZ+', 'Car'),
('Tata', 'Ace', 'Gold', 'Commercial Vehicle'),
('Mercedes Benz', 'C220', 'CDI BS-VI', 'Car'),
('BMW', '3 Series', '320d', 'Car'),
('Hero', 'XPULSE', '200V', 'Bike'),
('Bajaj', 'Pulsar', '150', 'Bike'),
('Ashok Leyland', 'Dost', 'Strong', 'Commercial Vehicle');

INSERT INTO sellers (seller_name, seller_type, contact_person, email, mobile, business_type) VALUES
('Surveyor Seller', 'Surveyor', 'Satish Shahapurkar', 'srshapurkar@gmail.com', '9822069766', 'Insurance'),
('HDFC Ergo General Insurance', 'Insurance', 'Salvage Desk', 'salvage@hdfcergo.com', '9999999999', 'Insurance'),
('Bajaj Allianz', 'Insurance', 'Claims', 'claims@bajajallianz.co.in', '9888888888', 'Insurance'),
('GoDigit General', 'Insurance', 'Salvage', 'salvage@godigit.com', '9777777777', 'Insurance'),
('ICICI Lombard', 'Insurance', 'Salvage', 'salvage@icicilombard.com', '9666666666', 'Insurance'),
('Bank Repo Seller', 'Bank', 'Repo Manager', 'repo@bank.example.com', '9555555555', 'Bank');

INSERT INTO staff (name, email, mobile, role_label, zone) VALUES
('Sanjeev Sharma', 'sanjeev.sharma@auctionportal.local', '9000000001', 'Relationship Manager', 'West'),
('Ata Ullah Shaikh', 'ata.shaikh@auctionportal.local', '8010035503', 'CD Contact', 'West'),
('Ravi Shankar Tripathi', 'ravi.tripathi@auctionportal.local', '9205089261', 'BD Regional Head', 'South'),
('Abhishek Singh', 'abhishek.singh@auctionportal.local', '9000000002', 'Inventory Creator', 'North'),
('Avdhesh Kumar', 'avdhesh.kumar@auctionportal.local', '9000000003', 'Admin', 'North');

INSERT INTO buyer_groups (group_name, business, vehicle_type, region, state, city, seller) VALUES
('INS All India', 'Insurance', '4 Wheeler', NULL, NULL, NULL, 'NA'),
('INS East India', 'Insurance', NULL, 'East', NULL, NULL, 'NA'),
('INS West India', 'Insurance', '4 Wheeler', 'West', NULL, NULL, 'NA'),
('INS South India', 'Insurance', '4 Wheeler', 'South', NULL, NULL, 'NA'),
('INS North India', 'Insurance', '4 Wheeler', 'North', NULL, NULL, 'NA'),
('Chennai Flood Buyers', 'Insurance', '4 Wheeler', 'South', 'Tamil Nadu', 'Chennai', 'NA'),
('INS HDFC Ergo', 'Insurance', '4 Wheeler', NULL, NULL, NULL, 'HDFC Ergo'),
('Bank Buyers All India', 'Bank', '4 Wheeler', NULL, NULL, NULL, 'NA'),
('Dummy Group', 'Insurance', NULL, NULL, NULL, NULL, 'NA'),
('CV Commercial Buyers', 'Insurance', 'Commercial Vehicle', NULL, NULL, NULL, 'NA');

INSERT INTO auctions (auction_name, business_type, auction_type, format, auction_close_type, vehicle_types, client_name, bid_limit, terms_conditions, show_reg_no, show_vehicle_download, show_tnc, show_gst, status, start_date, end_date)
SELECT 'Salvage Auction Luxury Vehicle Demo', 'Insurance', 'Online', 'Close', 'Hide Rank', 'Car, Commercial Vehicle', 'AuctionPortal', 20,
'<ol><li><b>AuctionPortal T&amp;C:</b> Buyer must verify documents on Vahan. Lifting as per seller terms.</li></ol>',
1,1,1,1,'active', DATE_ADD(NOW(), INTERVAL -1 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY)
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM auctions WHERE auction_name = 'Salvage Auction Luxury Vehicle Demo');

INSERT INTO vehicles (auction_id, public_vid, start_date, end_date, reg_no, make, model, variant, specification, make_year, fuel_type, transmission, ownership, city, state, zone, yard_name, yard_location, rc_available, luxury_vehicle, seller_id, contact_person_name, contact_person_email, contact_person_no, cd_contact_name, cd_contact_no, summary, increment_type, increment_amount, bid_limit, no_of_bids_limit, base_price, reserve_price, expected_price, status, image_identifier)
SELECT a.id, 'LWN3S8VK', DATE_ADD(NOW(), INTERVAL -1 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY),
'MH12MR9072', 'Mercedes Benz', 'C220', 'CDI', 'BS-VI', 2016, 'Diesel', 'Automatic', '2nd Owner',
'Kolhapur', 'Maharashtra', 'West', 'Central Automobiles, Kolhapur', 'Kolhapur', 'Original', 'Yes',
1, 'Satish Shahapurkar', 'srshapurkar@gmail.com', '9822069766', 'Ata Ullah Shaikh', '8010035503',
'Tax Details Not Mentioned Please Check On Vahan. Buyer Needs To Prepare Affidavit On Rs 200 Stamp.',
'Fixed', 1000, 20, 20, 0, 0, 0, 'live', 'MH12MR9072'
FROM auctions a
WHERE a.auction_name = 'Salvage Auction Luxury Vehicle Demo'
AND NOT EXISTS (SELECT 1 FROM vehicles WHERE reg_no = 'MH12MR9072')
LIMIT 1;

INSERT INTO auction_vehicle_stats (vehicle_id)
SELECT v.id FROM vehicles v WHERE v.reg_no = 'MH12MR9072'
AND NOT EXISTS (SELECT 1 FROM auction_vehicle_stats s WHERE s.vehicle_id = v.id);

INSERT INTO participants (participant_name, visible_name, participant_type, user_type, user_id_code, entity_type, contact_person_name, contact_mobile, registered_mobile, email, password, buyer_eligible_business, buyer_type, city, status, gst_registered, permanent_city, permanent_state, start_date, expiry_date, gcd_code)
SELECT 'Demo Buyer', 'Demo Buyer', 'Buyer', 'Non-Employee', 'MH202600001', 'Individual', 'Demo Buyer', '9000000000', '9000000000',
'demo.buyer@auctionportal.local', '$2y$10$NNvzkGmmu/YCuzRUSQJLgO28TJeFUWdpp2.30qtXJ3F2ebVJM1tkq',
'Bank', 'Momentary Buyers', 'Mumbai', 'Active', 'NO', 'Mumbai', 'Maharashtra', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'GCD100001'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM participants WHERE user_id_code = 'MH202600001');

INSERT INTO participant_wallets (participant_id, wallet_balance, current_buying_limit, initial_buying_limit)
SELECT p.id, 50000, 500000, 500000 FROM participants p WHERE p.user_id_code = 'MH202600001'
AND NOT EXISTS (SELECT 1 FROM participant_wallets w WHERE w.participant_id = p.id);
