SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  mobile VARCHAR(20) NULL,
  role ENUM('super_admin','admin','qc','kam','bd','tl','staff') NOT NULL DEFAULT 'staff',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS states (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  zone VARCHAR(50) NULL,
  code VARCHAR(10) NULL,
  UNIQUE KEY uk_state_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  state_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  KEY idx_city_state (state_id),
  CONSTRAINT fk_city_state FOREIGN KEY (state_id) REFERENCES states(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mmv (
  id INT AUTO_INCREMENT PRIMARY KEY,
  make VARCHAR(100) NOT NULL,
  model VARCHAR(100) NOT NULL,
  variant VARCHAR(150) NULL,
  vehicle_type VARCHAR(50) NULL,
  KEY idx_mmv_make (make),
  KEY idx_mmv_model (model)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sellers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  seller_name VARCHAR(200) NOT NULL,
  seller_type VARCHAR(100) NULL,
  contact_person VARCHAR(150) NULL,
  email VARCHAR(150) NULL,
  mobile VARCHAR(20) NULL,
  company_working_for VARCHAR(200) NULL,
  business_type VARCHAR(50) NULL DEFAULT 'Insurance',
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NULL,
  mobile VARCHAR(20) NULL,
  role_label VARCHAR(100) NULL,
  zone VARCHAR(50) NULL,
  is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auctions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  auction_name VARCHAR(255) NOT NULL,
  business_type VARCHAR(50) NOT NULL DEFAULT 'Insurance',
  auction_type VARCHAR(50) NOT NULL DEFAULT 'Online',
  format VARCHAR(50) NOT NULL DEFAULT 'Close',
  auction_close_type VARCHAR(50) DEFAULT 'Hide Rank',
  vehicle_types TEXT NULL,
  region VARCHAR(100) NULL,
  state_id INT NULL,
  city_id INT NULL,
  client_name VARCHAR(100) DEFAULT 'AuctionPortal',
  auction_tl_id INT NULL,
  bid_limit INT DEFAULT 20,
  block_auctions TINYINT(1) DEFAULT 0,
  terms_conditions LONGTEXT NULL,
  show_reg_no TINYINT(1) DEFAULT 1,
  show_vehicle_download TINYINT(1) DEFAULT 1,
  show_tnc TINYINT(1) DEFAULT 1,
  show_chassis_no TINYINT(1) DEFAULT 0,
  show_engine_no TINYINT(1) DEFAULT 0,
  show_gst TINYINT(1) DEFAULT 1,
  auto_bid TINYINT(1) DEFAULT 0,
  extend_for_less_bid TINYINT(1) DEFAULT 0,
  show_without_login TINYINT(1) DEFAULT 0,
  view_only TINYINT(1) DEFAULT 0,
  only_pcc_buyers TINYINT(1) DEFAULT 0,
  allow_all_participants TINYINT(1) DEFAULT 0,
  freeze_base_price TINYINT(1) DEFAULT 0,
  status ENUM('draft','active','closed','cancelled') DEFAULT 'draft',
  start_date DATETIME NULL,
  end_date DATETIME NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_auction_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  auction_id INT NULL,
  public_vid VARCHAR(20) NULL,
  image_identifier VARCHAR(100) NULL,
  lot_id VARCHAR(50) NULL,
  start_date DATETIME NULL,
  end_date DATETIME NULL,
  acr_datetime DATETIME NULL,
  intimation_date DATETIME NULL,
  bid_sheet_send_date DATETIME NULL,
  acknowledgement_date DATETIME NULL,
  contact_person_email VARCHAR(150) NULL,
  contact_person_name VARCHAR(150) NULL,
  contact_person_no VARCHAR(30) NULL,
  contact_person_type VARCHAR(50) NULL,
  acr_cc_email TEXT NULL,
  acr_subject VARCHAR(255) NULL,
  reg_no VARCHAR(50) NULL,
  engine_no VARCHAR(100) NULL,
  chassis_no VARCHAR(100) NULL,
  claim_no VARCHAR(100) NULL,
  seller_id INT NULL,
  seller_email VARCHAR(150) NULL,
  enable_vahan TINYINT(1) DEFAULT 0,
  auto_extend TINYINT(1) DEFAULT 0,
  auto_extend_interval INT DEFAULT 0,
  auto_extend_time INT DEFAULT 0,
  auto_extend_cycles INT DEFAULT 0,
  auto_extend_used INT DEFAULT 0,
  bid_limit INT DEFAULT 20,
  yard_name VARCHAR(200) NULL,
  yard_location VARCHAR(200) NULL,
  state VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  zone VARCHAR(50) NULL,
  branch_zone VARCHAR(50) NULL,
  branch_state VARCHAR(100) NULL,
  branch_city VARCHAR(100) NULL,
  cd_contact_name VARCHAR(150) NULL,
  cd_contact_no VARCHAR(30) NULL,
  cd_contact_email VARCHAR(150) NULL,
  other_manager VARCHAR(150) NULL,
  bd_regional_head VARCHAR(150) NULL,
  post_auction_manager VARCHAR(150) NULL,
  cardekho_tl VARCHAR(150) NULL,
  ageing VARCHAR(50) NULL,
  reserve_price DECIMAL(15,2) DEFAULT 0,
  expected_price DECIMAL(15,2) DEFAULT 0,
  base_price DECIMAL(15,2) DEFAULT 0,
  pre_approved_price DECIMAL(15,2) DEFAULT 0,
  valuation_amount DECIMAL(15,2) DEFAULT 0,
  vehicle_type VARCHAR(50) NULL,
  make VARCHAR(100) NULL,
  model VARCHAR(100) NULL,
  variant VARCHAR(150) NULL,
  specification VARCHAR(200) NULL,
  luxury_vehicle VARCHAR(10) DEFAULT 'No',
  shape VARCHAR(50) NULL,
  make_year INT NULL,
  make_month INT NULL,
  fuel_type VARCHAR(50) NULL,
  color VARCHAR(50) NULL,
  odometer VARCHAR(50) NULL,
  rc_available VARCHAR(50) NULL,
  ownership VARCHAR(50) NULL,
  reg_date DATE NULL,
  reg_type VARCHAR(50) NULL,
  tax_validity_date DATE NULL,
  tax_amount_pending VARCHAR(100) NULL,
  road_tax_validity VARCHAR(50) NULL,
  transmission VARCHAR(50) NULL,
  permit_type VARCHAR(50) NULL,
  permit_expiry_date DATE NULL,
  fitness_expiry_date DATE NULL,
  flood_infected VARCHAR(10) DEFAULT 'No',
  hypothecated VARCHAR(10) NULL,
  bank_name VARCHAR(150) NULL,
  bank_noc VARCHAR(50) NULL,
  hypothecated_amount DECIMAL(15,2) NULL,
  idv_value DECIMAL(15,2) NULL,
  taxi_type VARCHAR(50) NULL,
  insured_name VARCHAR(150) NULL,
  surveyor_name VARCHAR(150) NULL,
  superdari_status VARCHAR(10) DEFAULT 'No',
  theft_recovery VARCHAR(10) DEFAULT 'No',
  transit_vehicle VARCHAR(10) DEFAULT 'No',
  owner_type VARCHAR(50) NULL,
  loan_paid_off VARCHAR(50) NULL,
  vehicle_condition VARCHAR(50) DEFAULT 'Normal',
  summary TEXT NULL,
  customer_name VARCHAR(150) NULL,
  customer_phone VARCHAR(30) NULL,
  increment_type VARCHAR(20) DEFAULT 'Fixed',
  increment_amount DECIMAL(15,2) DEFAULT 1000,
  interval_amount DECIMAL(15,2) DEFAULT 0,
  no_of_bids_limit INT DEFAULT 20,
  keys_available VARCHAR(20) DEFAULT '0',
  accidental VARCHAR(10) DEFAULT 'No',
  towing_kilometers VARCHAR(50) NULL,
  parking_entry_date DATE NULL,
  per_day_parking_charges DECIMAL(12,2) NULL,
  towing_agency_name VARCHAR(150) NULL,
  repo_date DATE NULL,
  last_rto_reg_date DATE NULL,
  last_rto_reg_location VARCHAR(150) NULL,
  wheels VARCHAR(20) NULL,
  tonnage VARCHAR(50) NULL,
  faremeter VARCHAR(50) NULL,
  emission_gas VARCHAR(50) NULL,
  power_steering VARCHAR(20) NULL,
  door_count VARCHAR(20) NULL,
  climate_control VARCHAR(50) NULL,
  octroi_paid VARCHAR(20) NULL,
  odometer_tampered VARCHAR(20) NULL,
  ce_name VARCHAR(150) NULL,
  no_claim_bonus VARCHAR(50) NULL,
  no_claim_percent VARCHAR(20) NULL,
  refurbishment_cost DECIMAL(15,2) NULL,
  loan_agreement_no VARCHAR(100) NULL,
  price_index_price DECIMAL(15,2) NULL,
  delivery_days INT NULL,
  lifting_days_after_approval INT NULL,
  payment_terms TEXT NULL,
  internal_remarks TEXT NULL,
  listing_remarks TEXT NULL,
  buyer_commission_amount DECIMAL(15,2) NULL,
  buyer_source_commission_type VARCHAR(50) NULL,
  buyer_source_commission_amount DECIMAL(15,2) NULL,
  repair_liability VARCHAR(100) NULL,
  seller_fee DECIMAL(15,2) NULL,
  seller_fee_remarks TEXT NULL,
  seller_commission_type VARCHAR(50) NULL,
  seller_commission_amount DECIMAL(15,2) NULL,
  buyer_commission_type VARCHAR(50) NULL,
  rc_fuel_endorsement VARCHAR(100) NULL,
  hot_deal TINYINT(1) DEFAULT 0,
  status ENUM('draft','live','ended','sold','cancelled','hold') DEFAULT 'draft',
  qc_status VARCHAR(30) DEFAULT NULL,
  post_status VARCHAR(50) DEFAULT NULL,
  created_by INT NULL,
  updated_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_veh_auction (auction_id),
  KEY idx_veh_reg (reg_no),
  KEY idx_veh_status (status),
  KEY idx_veh_vid (public_vid),
  KEY idx_veh_auction_status (auction_id, status),
  KEY idx_veh_status_end (status, end_date),
  CONSTRAINT fk_veh_auction FOREIGN KEY (auction_id) REFERENCES auctions(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicle_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  thumb_path VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  is_default TINYINT(1) DEFAULT 0,
  tag VARCHAR(100) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_img_veh (vehicle_id),
  KEY idx_img_veh_default (vehicle_id, is_default, sort_order),
  CONSTRAINT fk_img_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS participants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_name VARCHAR(200) NOT NULL,
  visible_name VARCHAR(200) NULL,
  use_visible_name TINYINT(1) DEFAULT 0,
  participant_type VARCHAR(50) DEFAULT 'Buyer',
  user_type VARCHAR(50) DEFAULT 'Non-Employee',
  user_id_code VARCHAR(50) NULL UNIQUE,
  participant_client VARCHAR(100) DEFAULT 'AuctionPortal',
  entity_type VARCHAR(50) DEFAULT 'Individual',
  pan_no VARCHAR(20) NULL,
  pan_registered_name VARCHAR(200) NULL,
  pan_status VARCHAR(50) NULL,
  aadhaar_seeding_status VARCHAR(50) NULL,
  contact_person_name VARCHAR(150) NULL,
  contact_mobile VARCHAR(20) NULL,
  registered_mobile VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  password VARCHAR(255) NULL,
  buyer_eligible_business VARCHAR(50) NULL,
  buyer_type VARCHAR(50) DEFAULT 'Momentary Buyers',
  relationship_manager_id INT NULL,
  acquired_by_id INT NULL,
  gcd_code VARCHAR(50) NULL,
  oracle_customer_account VARCHAR(50) NULL,
  oracle_customer_number VARCHAR(50) NULL,
  otp_verification VARCHAR(50) DEFAULT 'Disabled',
  start_date DATE NULL,
  expiry_date DATE NULL,
  pcc_verified TINYINT(1) DEFAULT 0,
  comment TEXT NULL,
  gst_registered VARCHAR(10) DEFAULT 'NO',
  permanent_address TEXT NULL,
  permanent_pincode VARCHAR(20) NULL,
  permanent_state VARCHAR(100) NULL,
  permanent_city VARCHAR(100) NULL,
  office_same_as_permanent TINYINT(1) DEFAULT 1,
  office_address TEXT NULL,
  office_pincode VARCHAR(20) NULL,
  office_state VARCHAR(100) NULL,
  office_city VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  status VARCHAR(80) DEFAULT 'Active',
  is_locked TINYINT(1) DEFAULT 0,
  enable_view_only TINYINT(1) DEFAULT 0,
  view_only_label VARCHAR(50) DEFAULT 'Bank',
  payment_link VARCHAR(255) NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_part_mobile (registered_mobile),
  KEY idx_part_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS participant_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  doc_type VARCHAR(50) NOT NULL,
  file_path VARCHAR(255) NULL,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_part_doc (participant_id, doc_type),
  CONSTRAINT fk_doc_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS participant_wallets (
  participant_id INT PRIMARY KEY,
  wallet_balance DECIMAL(15,2) DEFAULT 0,
  security_deposit DECIMAL(15,2) DEFAULT 0,
  noc_deposit DECIMAL(15,2) DEFAULT 0,
  tav_deposit DECIMAL(15,2) DEFAULT 0,
  blocked_amount DECIMAL(15,2) DEFAULT 0,
  initial_buying_limit DECIMAL(15,2) DEFAULT 0,
  used_buying_limit DECIMAL(15,2) DEFAULT 0,
  current_buying_limit DECIMAL(15,2) DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_wallet_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS wallet_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  txn_date DATETIME NOT NULL,
  txn_type VARCHAR(50) NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  description TEXT NULL,
  outstanding_balance DECIMAL(15,2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'Completed',
  payment_verification_date DATETIME NULL,
  added_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_wtxn_part (participant_id),
  CONSTRAINT fk_wtxn_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fee_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  fee_date DATETIME NOT NULL,
  fee_type VARCHAR(100) NULL,
  amount DECIMAL(15,2) NOT NULL,
  description TEXT NULL,
  added_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fee_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS deposit_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  deposit_date DATETIME NOT NULL,
  deposit_type VARCHAR(100) NULL,
  amount DECIMAL(15,2) NOT NULL,
  description TEXT NULL,
  added_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dep_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS buyer_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  group_name VARCHAR(200) NOT NULL,
  business VARCHAR(50) DEFAULT 'Insurance',
  vehicle_type VARCHAR(50) NULL,
  region VARCHAR(50) NULL,
  state VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  seller VARCHAR(150) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS group_participants (
  group_id INT NOT NULL,
  participant_id INT NOT NULL,
  PRIMARY KEY (group_id, participant_id),
  CONSTRAINT fk_gp_group FOREIGN KEY (group_id) REFERENCES buyer_groups(id) ON DELETE CASCADE,
  CONSTRAINT fk_gp_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS participant_preferences (
  participant_id INT PRIMARY KEY,
  preferences_json TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pref_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS participant_addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  address_type VARCHAR(50) DEFAULT 'Other',
  address TEXT NULL,
  pincode VARCHAR(20) NULL,
  state VARCHAR(100) NULL,
  city VARCHAR(100) NULL,
  is_default TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_addr_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS seller_blacklist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  seller_id INT NULL,
  seller_name VARCHAR(200) NULL,
  reason TEXT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sbl_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auction_blacklist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  auction_id INT NULL,
  reason TEXT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_abl_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS communication_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NULL,
  vehicle_id INT NULL,
  channel VARCHAR(50) DEFAULT 'email',
  subject VARCHAR(255) NULL,
  body TEXT NULL,
  status VARCHAR(50) DEFAULT 'sent',
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS refunds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  reason TEXT NULL,
  status VARCHAR(50) DEFAULT 'Pending',
  processed_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME NULL,
  CONSTRAINT fk_ref_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  participant_id INT NOT NULL,
  account_holder VARCHAR(200) NULL,
  bank_name VARCHAR(150) NULL,
  account_number VARCHAR(50) NULL,
  ifsc VARCHAR(20) NULL,
  branch VARCHAR(150) NULL,
  is_primary TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_acc_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bids (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  participant_id INT NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  is_autobid TINYINT(1) DEFAULT 0,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_bid_veh (vehicle_id),
  KEY idx_bid_part (participant_id),
  KEY idx_bid_amount (vehicle_id, amount),
  KEY idx_bid_veh_created (vehicle_id, created_at),
  CONSTRAINT fk_bid_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  CONSTRAINT fk_bid_part FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS auction_vehicle_stats (
  vehicle_id INT PRIMARY KEY,
  highest_bid DECIMAL(15,2) DEFAULT 0,
  highest_bidder_id INT NULL,
  winner_bid DECIMAL(15,2) DEFAULT 0,
  winner_id INT NULL,
  bid_count INT DEFAULT 0,
  bidder_count INT DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_stats_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS post_auction_actions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  qc_status VARCHAR(20) DEFAULT 'QC Done',
  action_type VARCHAR(50) DEFAULT 'Schedule ACR',
  highest_bid DECIMAL(15,2) NULL,
  final_bid DECIMAL(15,2) NULL,
  final_bidder_id INT NULL,
  adjustment_percent DECIMAL(8,2) DEFAULT 0,
  calculated_amount DECIMAL(15,2) NULL,
  transaction_fee DECIMAL(15,2) NULL,
  action_date DATE NULL,
  approved_date DATE NULL,
  approved_by VARCHAR(150) NULL,
  template_name VARCHAR(100) DEFAULT 'Normal Quote',
  acr_scheduled_at DATETIME NULL,
  email_to TEXT NULL,
  email_cc TEXT NULL,
  email_subject VARCHAR(255) NULL,
  seller_comments TEXT NULL,
  internal_comments TEXT NULL,
  mail_status VARCHAR(50) DEFAULT 'pending',
  published TINYINT(1) DEFAULT 0,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_paa_veh (vehicle_id),
  CONSTRAINT fk_paa_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  post_action_id INT NULL,
  template_name VARCHAR(100) DEFAULT 'Normal Quote',
  winning_bid DECIMAL(15,2) NULL,
  runner1_bid DECIMAL(15,2) NULL,
  runner2_bid DECIMAL(15,2) NULL,
  quote_validity VARCHAR(50) DEFAULT '90 Days',
  rc_book_status VARCHAR(100) NULL,
  html_content LONGTEXT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_quote_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS followups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  note TEXT NOT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fu_veh FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS inventory_uploads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  auction_id INT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  row_count INT DEFAULT 0,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_iu_auction (auction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lead_name VARCHAR(200) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  city VARCHAR(100) NULL,
  state VARCHAR(100) NULL,
  business_interest VARCHAR(50) DEFAULT 'Insurance',
  source VARCHAR(100) DEFAULT 'Website',
  status VARCHAR(50) DEFAULT 'New',
  buyer_type VARCHAR(50) DEFAULT 'Momentary Buyers',
  assigned_to INT NULL,
  vehicle_interest TEXT NULL,
  comments TEXT NULL,
  participant_id INT NULL,
  last_followup_at DATETIME NULL,
  onboarded_at DATETIME NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_lead_status (status),
  KEY idx_lead_mobile (mobile),
  KEY idx_lead_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS lead_followups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lead_id INT NOT NULL,
  note TEXT NOT NULL,
  next_followup_at DATETIME NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_lf_lead (lead_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
