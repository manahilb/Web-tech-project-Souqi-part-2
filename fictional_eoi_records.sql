-- filename: fictional_eoi_records.sql
-- author:  Minna Albadri
-- created: 06/12/2026
-- last modified: 11/12/2026
-- description: Fake applications to test the manager page. Safe to import again.

-- fictional_eoi_records.sql
-- Fictional applications so the manager's filters and sorting have records to show.
-- All names, addresses, emails and phone numbers are made up.

DELETE FROM eoi WHERE email IN (
  'sara.ahmed@example.com', 'omar.khalid@example.com', 'layla.hassan@example.com',
  'yusuf.ali@example.com', 'aisha.ahmed@example.com'
);

-- Remove this file's own records first (they all use @demo.example emails),
-- so running the file again replaces them instead of adding duplicates.
-- Real applications, like the one submitted through apply.php, are not touched.
DELETE FROM eoi WHERE email LIKE '%@demo.example';

-- Fictional records for filtering and sorting (two jobs, all three statuses).
INSERT INTO eoi (ref, firstname, lastname, dob, gender, street, suburb, state, postcode, email, phone, skills, otherskills, status) VALUES
('SQU02', 'Layla',  'Hassan',  '1999-01-25', 'female', '8 Collins St',    'Melbourne',  'VIC', '3000', 'layla.hassan@demo.example',  '0412345601', 'figma,accessibility', 'User research', 'New'),
('SQF01', 'Sara',   'Ahmed',   '2000-04-12', 'female', '12 George St',    'Sydney',     'NSW', '2000', 'sara.ahmed@demo.example',    '0412345602', 'html,css',            NULL,            'New'),
('SQF01', 'Omar',   'Khalid',  '1998-09-03', 'male',   '5 Queen St',      'Brisbane',   'QLD', '4000', 'omar.khalid@demo.example',   '0412345603', 'html,css,git',       NULL,            'Current'),
('SQU02', 'Yusuf',  'Ali',     '1997-06-30', 'male',   '20 Hay St',       'Perth',      'WA',  '6000', 'yusuf.ali@demo.example',     '0412345604', 'figma,html',          NULL,            'Final'),
('SQF01', 'Aisha',  'Ahmed',   '2001-11-08', 'female', '3 Rundle Mall',   'Adelaide',   'SA',  '5000', 'aisha.ahmed@demo.example',   '0412345605', 'css,accessibility',   NULL,            'Current'),
('SQU02', 'Sara',   'Mansour', '1996-02-17', 'female', '14 Elizabeth St', 'Hobart',     'TAS', '7000', 'sara.mansour@demo.example',  '0412345606', 'figma',                'Illustration',  'New'),
('SQF01', 'Karim',  'Ahmed',   '1995-07-22', 'male',   '9 Mitchell St',   'Darwin',     'NT',  '0800', 'karim.ahmed@demo.example',   '0412345607', 'html,css,git',       NULL,            'Final'),
('SQU02', 'Noor',   'Saleh',   '2002-03-05', 'other',  '27 London Cct',   'Canberra',   'ACT', '2601', 'noor.saleh@demo.example',    '0412345608', 'figma,css',           NULL,            'Current'),
('SQF01', 'Daniel', 'Brown',   '1999-12-01', 'male',   '41 Bourke St',    'Melbourne',  'VIC', '3000', 'daniel.brown@demo.example',  '0412345609', 'html,git',            NULL,            'New'),
('SQU02', 'Mariam', 'Yousef',  '2000-08-19', 'female', '6 Pitt St',       'Sydney',     'NSW', '2000', 'mariam.yousef@demo.example', '0412345610', 'figma,accessibility', NULL,            'New');

-- Disposable records for showing "Delete by job reference".
INSERT INTO eoi (ref, firstname, lastname, dob, gender, street, suburb, state, postcode, email, phone, skills, otherskills, status) VALUES
('TST99', 'Test', 'Disposable', '2000-01-01', 'other', '1 Test St', 'Melbourne', 'VIC', '3000', 'test.one@demo.example', '0400000001', 'html', 'Delete me in the demo', 'New'),
('TST99', 'Test', 'Temporary',  '2000-01-02', 'other', '2 Test St', 'Melbourne', 'VIC', '3000', 'test.two@demo.example', '0400000002', 'css',  'Delete me in the demo', 'New');

-- Acknowledgement
-- Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
-- and testing of this file. The data was checked by Minna.
