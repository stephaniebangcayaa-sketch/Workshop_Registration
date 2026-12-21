-- SAMPLE DATA: 20 IT workshops, 100 participants, 400 registrations (20 per workshop).
-- Run ONCE, after upgrade.sql (or after a fresh regist_db.sql / railway_import.sql).
-- Dates are relative to the day you import, so statuses match the schedules.
-- All sample accounts use the password Sample123!  Do not load this on a real production site.

SET @admin = (SELECT id FROM users WHERE role = 'admin' ORDER BY id LIMIT 1);
START TRANSACTION;

INSERT INTO users (username, password, role, first_name, middle_name, last_name, email, phone) VALUES
('sample001', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Juan', NULL, 'Santos', 'juan.santos001@example.com', '09170000100'),
('sample002', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Maria', NULL, 'Reyes', 'maria.reyes002@example.com', '09170000101'),
('sample003', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jose', NULL, 'Cruz', 'jose.cruz003@example.com', '09170000102'),
('sample004', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Angela', NULL, 'Bautista', 'angela.bautista004@example.com', '09170000103'),
('sample005', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Mark', NULL, 'Ocampo', 'mark.ocampo005@example.com', '09170000104'),
('sample006', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Kristine', NULL, 'Garcia', 'kristine.garcia006@example.com', '09170000105'),
('sample007', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'John', NULL, 'Mendoza', 'john.mendoza007@example.com', '09170000106'),
('sample008', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jasmine', NULL, 'Torres', 'jasmine.torres008@example.com', '09170000107'),
('sample009', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Paolo', NULL, 'Flores', 'paolo.flores009@example.com', '09170000108'),
('sample010', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Nicole', NULL, 'Villanueva', 'nicole.villanueva010@example.com', '09170000109'),
('sample011', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Carlo', NULL, 'Ramos', 'carlo.ramos011@example.com', '09170000110'),
('sample012', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Bea', NULL, 'Castillo', 'bea.castillo012@example.com', '09170000111'),
('sample013', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Miguel', NULL, 'Aquino', 'miguel.aquino013@example.com', '09170000112'),
('sample014', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Trisha', NULL, 'Navarro', 'trisha.navarro014@example.com', '09170000113'),
('sample015', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Rafael', NULL, 'Mercado', 'rafael.mercado015@example.com', '09170000114'),
('sample016', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Camille', NULL, 'Salazar', 'camille.salazar016@example.com', '09170000115'),
('sample017', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Joshua', NULL, 'Domingo', 'joshua.domingo017@example.com', '09170000116'),
('sample018', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Alyssa', NULL, 'Pascual', 'alyssa.pascual018@example.com', '09170000117'),
('sample019', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Gabriel', NULL, 'Rivera', 'gabriel.rivera019@example.com', '09170000118'),
('sample020', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Sofia', NULL, 'Lopez', 'sofia.lopez020@example.com', '09170000119'),
('sample021', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Juan', NULL, 'Torres', 'juan.torres021@example.com', '09170000120'),
('sample022', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Maria', NULL, 'Flores', 'maria.flores022@example.com', '09170000121'),
('sample023', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jose', NULL, 'Villanueva', 'jose.villanueva023@example.com', '09170000122'),
('sample024', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Angela', NULL, 'Ramos', 'angela.ramos024@example.com', '09170000123'),
('sample025', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Mark', NULL, 'Castillo', 'mark.castillo025@example.com', '09170000124'),
('sample026', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Kristine', NULL, 'Aquino', 'kristine.aquino026@example.com', '09170000125'),
('sample027', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'John', NULL, 'Navarro', 'john.navarro027@example.com', '09170000126'),
('sample028', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jasmine', NULL, 'Mercado', 'jasmine.mercado028@example.com', '09170000127'),
('sample029', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Paolo', NULL, 'Salazar', 'paolo.salazar029@example.com', '09170000128'),
('sample030', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Nicole', NULL, 'Domingo', 'nicole.domingo030@example.com', '09170000129'),
('sample031', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Carlo', NULL, 'Pascual', 'carlo.pascual031@example.com', '09170000130'),
('sample032', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Bea', NULL, 'Rivera', 'bea.rivera032@example.com', '09170000131'),
('sample033', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Miguel', NULL, 'Lopez', 'miguel.lopez033@example.com', '09170000132'),
('sample034', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Trisha', NULL, 'Santos', 'trisha.santos034@example.com', '09170000133'),
('sample035', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Rafael', NULL, 'Reyes', 'rafael.reyes035@example.com', '09170000134'),
('sample036', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Camille', NULL, 'Cruz', 'camille.cruz036@example.com', '09170000135'),
('sample037', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Joshua', NULL, 'Bautista', 'joshua.bautista037@example.com', '09170000136'),
('sample038', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Alyssa', NULL, 'Ocampo', 'alyssa.ocampo038@example.com', '09170000137'),
('sample039', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Gabriel', NULL, 'Garcia', 'gabriel.garcia039@example.com', '09170000138'),
('sample040', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Sofia', NULL, 'Mendoza', 'sofia.mendoza040@example.com', '09170000139'),
('sample041', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Juan', NULL, 'Mercado', 'juan.mercado041@example.com', '09170000140'),
('sample042', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Maria', NULL, 'Salazar', 'maria.salazar042@example.com', '09170000141'),
('sample043', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jose', NULL, 'Domingo', 'jose.domingo043@example.com', '09170000142'),
('sample044', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Angela', NULL, 'Pascual', 'angela.pascual044@example.com', '09170000143'),
('sample045', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Mark', NULL, 'Rivera', 'mark.rivera045@example.com', '09170000144'),
('sample046', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Kristine', NULL, 'Lopez', 'kristine.lopez046@example.com', '09170000145'),
('sample047', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'John', NULL, 'Santos', 'john.santos047@example.com', '09170000146'),
('sample048', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jasmine', NULL, 'Reyes', 'jasmine.reyes048@example.com', '09170000147'),
('sample049', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Paolo', NULL, 'Cruz', 'paolo.cruz049@example.com', '09170000148'),
('sample050', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Nicole', NULL, 'Bautista', 'nicole.bautista050@example.com', '09170000149'),
('sample051', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Carlo', NULL, 'Ocampo', 'carlo.ocampo051@example.com', '09170000150'),
('sample052', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Bea', NULL, 'Garcia', 'bea.garcia052@example.com', '09170000151'),
('sample053', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Miguel', NULL, 'Mendoza', 'miguel.mendoza053@example.com', '09170000152'),
('sample054', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Trisha', NULL, 'Torres', 'trisha.torres054@example.com', '09170000153'),
('sample055', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Rafael', NULL, 'Flores', 'rafael.flores055@example.com', '09170000154'),
('sample056', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Camille', NULL, 'Villanueva', 'camille.villanueva056@example.com', '09170000155'),
('sample057', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Joshua', NULL, 'Ramos', 'joshua.ramos057@example.com', '09170000156'),
('sample058', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Alyssa', NULL, 'Castillo', 'alyssa.castillo058@example.com', '09170000157'),
('sample059', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Gabriel', NULL, 'Aquino', 'gabriel.aquino059@example.com', '09170000158'),
('sample060', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Sofia', NULL, 'Navarro', 'sofia.navarro060@example.com', '09170000159'),
('sample061', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Juan', NULL, 'Reyes', 'juan.reyes061@example.com', '09170000160'),
('sample062', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Maria', NULL, 'Cruz', 'maria.cruz062@example.com', '09170000161'),
('sample063', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jose', NULL, 'Bautista', 'jose.bautista063@example.com', '09170000162'),
('sample064', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Angela', NULL, 'Ocampo', 'angela.ocampo064@example.com', '09170000163'),
('sample065', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Mark', NULL, 'Garcia', 'mark.garcia065@example.com', '09170000164'),
('sample066', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Kristine', NULL, 'Mendoza', 'kristine.mendoza066@example.com', '09170000165'),
('sample067', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'John', NULL, 'Torres', 'john.torres067@example.com', '09170000166'),
('sample068', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jasmine', NULL, 'Flores', 'jasmine.flores068@example.com', '09170000167'),
('sample069', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Paolo', NULL, 'Villanueva', 'paolo.villanueva069@example.com', '09170000168'),
('sample070', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Nicole', NULL, 'Ramos', 'nicole.ramos070@example.com', '09170000169'),
('sample071', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Carlo', NULL, 'Castillo', 'carlo.castillo071@example.com', '09170000170'),
('sample072', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Bea', NULL, 'Aquino', 'bea.aquino072@example.com', '09170000171'),
('sample073', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Miguel', NULL, 'Navarro', 'miguel.navarro073@example.com', '09170000172'),
('sample074', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Trisha', NULL, 'Mercado', 'trisha.mercado074@example.com', '09170000173'),
('sample075', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Rafael', NULL, 'Salazar', 'rafael.salazar075@example.com', '09170000174'),
('sample076', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Camille', NULL, 'Domingo', 'camille.domingo076@example.com', '09170000175'),
('sample077', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Joshua', NULL, 'Pascual', 'joshua.pascual077@example.com', '09170000176'),
('sample078', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Alyssa', NULL, 'Rivera', 'alyssa.rivera078@example.com', '09170000177'),
('sample079', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Gabriel', NULL, 'Lopez', 'gabriel.lopez079@example.com', '09170000178'),
('sample080', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Sofia', NULL, 'Santos', 'sofia.santos080@example.com', '09170000179'),
('sample081', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Juan', NULL, 'Flores', 'juan.flores081@example.com', '09170000180'),
('sample082', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Maria', NULL, 'Villanueva', 'maria.villanueva082@example.com', '09170000181'),
('sample083', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jose', NULL, 'Ramos', 'jose.ramos083@example.com', '09170000182'),
('sample084', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Angela', NULL, 'Castillo', 'angela.castillo084@example.com', '09170000183'),
('sample085', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Mark', NULL, 'Aquino', 'mark.aquino085@example.com', '09170000184'),
('sample086', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Kristine', NULL, 'Navarro', 'kristine.navarro086@example.com', '09170000185'),
('sample087', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'John', NULL, 'Mercado', 'john.mercado087@example.com', '09170000186'),
('sample088', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Jasmine', NULL, 'Salazar', 'jasmine.salazar088@example.com', '09170000187'),
('sample089', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Paolo', NULL, 'Domingo', 'paolo.domingo089@example.com', '09170000188'),
('sample090', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Nicole', NULL, 'Pascual', 'nicole.pascual090@example.com', '09170000189'),
('sample091', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Carlo', NULL, 'Rivera', 'carlo.rivera091@example.com', '09170000190'),
('sample092', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Bea', NULL, 'Lopez', 'bea.lopez092@example.com', '09170000191'),
('sample093', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Miguel', NULL, 'Santos', 'miguel.santos093@example.com', '09170000192'),
('sample094', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Trisha', NULL, 'Reyes', 'trisha.reyes094@example.com', '09170000193'),
('sample095', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Rafael', NULL, 'Cruz', 'rafael.cruz095@example.com', '09170000194'),
('sample096', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Camille', NULL, 'Bautista', 'camille.bautista096@example.com', '09170000195'),
('sample097', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Joshua', NULL, 'Ocampo', 'joshua.ocampo097@example.com', '09170000196'),
('sample098', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Alyssa', NULL, 'Garcia', 'alyssa.garcia098@example.com', '09170000197'),
('sample099', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Gabriel', NULL, 'Mendoza', 'gabriel.mendoza099@example.com', '09170000198'),
('sample100', '$2y$10$Kn.en1pDXJuDlwC8LTpRRenlzRxq74jJsombsC.BVO3kSbbRYlg0m', 'participant', 'Sofia', NULL, 'Torres', 'sofia.torres100@example.com', '09170000199');

INSERT INTO venues (venue_name, building, floor, room, capacity) SELECT 'IT Computer Laboratory 1','IT Building','2nd Floor','Lab 201',40 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM venues WHERE venue_name = 'IT Computer Laboratory 1');
INSERT INTO venues (venue_name, building, floor, room, capacity) SELECT 'IT Computer Laboratory 2','IT Building','3rd Floor','Lab 302',40 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM venues WHERE venue_name = 'IT Computer Laboratory 2');
INSERT INTO venues (venue_name, building, floor, room, capacity) SELECT 'Innovation Hub','Library Building','Ground Floor','Hub A',60 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM venues WHERE venue_name = 'Innovation Hub');

-- 1. Web Development Fundamentals
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Web Development Fundamentals', 'Web Development', 'Engr. Carlo Ramos', 'How websites work, from requests to a first deployed page.', DATE_ADD(CURDATE(), INTERVAL -60 DAY), '09:00', '16:00', 500, 30, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample001';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample002';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample003';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample004';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 84 DAY), NULL, NULL FROM users WHERE username = 'sample005';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample006';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample007';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample008';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample009';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 84 DAY), NULL, NULL FROM users WHERE username = 'sample010';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample011';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample012';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample013';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample014';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 84 DAY), NULL, NULL FROM users WHERE username = 'sample015';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample016';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample017';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample018';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample019';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 84 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample020';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 2. Introduction to Cybersecurity
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'Introduction to Cybersecurity', 'Cybersecurity', 'Ms. Bianca Torres, CISSP', 'Threats, passwords, phishing and everyday defence habits.', DATE_ADD(CURDATE(), INTERVAL -52 DAY), '08:30', '15:30', 400, 35, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample006';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample007';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample008';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample009';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample010';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample011';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample012';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample013';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample014';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample015';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample016';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample017';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample018';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample019';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample020';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample021';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample022';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample023';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample024';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 83 DAY), NULL, NULL FROM users WHERE username = 'sample025';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());

-- 3. Database Management Workshop
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Database Management Workshop', 'Databases', 'Prof. Daniel Reyes', 'Relational design, normalization and practical SQL queries.', DATE_ADD(CURDATE(), INTERVAL -45 DAY), '13:00', '17:00', 350, 25, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample011';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample012';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample013';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample014';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample015';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample016';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample017';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample018';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample019';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample020';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample021';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample022';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample023';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample024';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample025';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample026';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample027';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample028';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample029';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 82 DAY), NULL, NULL FROM users WHERE username = 'sample030';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());

-- 4. Python Programming Basics
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Python Programming Basics', 'Programming', 'Mr. Joshua Lim', 'Variables, loops, functions and small automation scripts.', DATE_ADD(CURDATE(), INTERVAL -38 DAY), '09:00', '15:00', 0, 30, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample016';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample017';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample018';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample019';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample020';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample021';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample022';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample023';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample024';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample025';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample026';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample027';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample028';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample029';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 81 DAY), NULL, NULL FROM users WHERE username = 'sample030';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample031';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample032';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample033';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample034';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 81 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample035';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());

-- 5. Java Programming Essentials
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Java Programming Essentials', 'Programming', 'Engr. Maria Santos', 'Object-oriented programming with classes and collections.', DATE_ADD(CURDATE(), INTERVAL -31 DAY), '08:00', '17:00', 450, 28, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample021';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample022';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample023';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample024';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample025';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample026';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample027';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample028';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample029';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample030';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample031';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample032';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample033';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample034';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample035';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample036';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample037';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample038';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample039';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 80 DAY), NULL, NULL FROM users WHERE username = 'sample040';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 450, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());

-- 6. UI/UX Design Fundamentals
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'UI/UX Design Fundamentals', 'Design', 'Ms. Andrea Cruz', 'User research, wireframing and clickable prototypes.', DATE_ADD(CURDATE(), INTERVAL -24 DAY), '10:00', '16:00', 300, 26, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample026';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample027';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample028';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample029';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample030';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample031';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample032';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample033';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample034';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample035';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample036';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample037';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample038';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample039';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample040';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample041';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample042';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample043';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample044';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 79 DAY), NULL, NULL FROM users WHERE username = 'sample045';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());

-- 7. Mobile Application Development
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Mobile Application Development', 'Mobile Development', 'Mr. Kevin Bautista', 'Build a simple cross-platform app from screens to storage.', DATE_ADD(CURDATE(), INTERVAL -17 DAY), '09:00', '17:00', 700, 30, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample031';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample032';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample033';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample034';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample035';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample036';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample037';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample038';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample039';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample040';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample041';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample042';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample043';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample044';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 78 DAY), NULL, NULL FROM users WHERE username = 'sample045';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample046';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample047';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample048';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample049';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 78 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample050';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 700, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 8. Cloud Computing Essentials
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Cloud Computing Essentials', 'Cloud', 'Engr. Paolo Navarro', 'Service models, virtual machines, storage and cost basics.', DATE_ADD(CURDATE(), INTERVAL -9 DAY), '13:00', '18:00', 600, 40, 'Completed', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample036';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample037';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample038';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample039';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample040';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample041';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample042';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample043';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample044';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample045';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample046';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample047';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample048';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample049';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample050';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Absent', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample051';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample052';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample053';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample054';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 77 DAY), NULL, NULL FROM users WHERE username = 'sample055';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 600, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO attendance (registration_id, status, marked_by, marked_at) VALUES (@r, 'Attended', @admin, NOW());

-- 9. Networking Fundamentals
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'Networking Fundamentals', 'Networking', 'Mr. Ernesto Villar, CCNA', 'IP addressing, subnetting, switching and routing basics.', DATE_ADD(CURDATE(), INTERVAL 0 DAY), '08:00', '20:00', 400, 30, 'Ongoing', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample041';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample042';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample043';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample044';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample045';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample046';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample047';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample048';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample049';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample050';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample051';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample052';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample053';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample054';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample055';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample056';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample057';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample058';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample059';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 76 DAY), NULL, NULL FROM users WHERE username = 'sample060';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 400, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 10. Data Analytics Workshop
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Data Analytics Workshop', 'Data', 'Ms. Clarisse Aquino', 'Clean, summarize and visualize data to support decisions.', DATE_ADD(CURDATE(), INTERVAL 8 DAY), '09:00', '16:00', 500, 30, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample046';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample047';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample048';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample049';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample050';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample051';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample052';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample053';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample054';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample055';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample056';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample057';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample058';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample059';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 75 DAY), NULL, NULL FROM users WHERE username = 'sample060';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample061';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample062';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample063';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample064';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 75 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample065';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 500, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 11. Artificial Intelligence Fundamentals
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Artificial Intelligence Fundamentals', 'Artificial Intelligence', 'Dr. Miguel Herrera', 'Core AI ideas, search, learning and responsible use.', DATE_ADD(CURDATE(), INTERVAL 15 DAY), '09:00', '12:00', 0, 50, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample051';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample052';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample053';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample054';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample055';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample056';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample057';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample058';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample059';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample060';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample061';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample062';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample063';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample064';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample065';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample066';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample067';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample068';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample069';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 74 DAY), NULL, NULL FROM users WHERE username = 'sample070';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());

-- 12. Machine Learning Introduction
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Machine Learning Introduction', 'Artificial Intelligence', 'Dr. Liza Fernandez', 'Supervised learning, model evaluation and a first classifier.', DATE_ADD(CURDATE(), INTERVAL 22 DAY), '13:00', '17:00', 650, 20, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample056';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample057';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample058';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample059';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample060';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample061';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample062';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample063';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample064';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample065';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample066';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample067';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample068';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample069';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample070';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample071';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample072';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample073';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample074';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 73 DAY), NULL, NULL FROM users WHERE username = 'sample075';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 650, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 13. Computer Hardware Troubleshooting
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'Computer Hardware Troubleshooting', 'Hardware', 'Mr. Ramil Ocampo', 'Diagnose boot, memory, storage and power faults hands-on.', DATE_ADD(CURDATE(), INTERVAL 26 DAY), '08:30', '16:30', 300, 24, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample061';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample062';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample063';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample064';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample065';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample066';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample067';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample068';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample069';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample070';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample071';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample072';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample073';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample074';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 72 DAY), NULL, NULL FROM users WHERE username = 'sample075';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample076';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample077';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample078';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample079';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 72 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample080';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 300, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 14. Software Development Lifecycle
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Software Development Lifecycle', 'Software Engineering', 'Engr. Joanna Sy', 'Requirements to maintenance, with Agile and Scrum practice.', DATE_ADD(CURDATE(), INTERVAL 30 DAY), '09:00', '15:00', 250, 35, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample066';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample067';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample068';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample069';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample070';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample071';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample072';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample073';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample074';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample075';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample076';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample077';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample078';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample079';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample080';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample081';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample082';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample083';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample084';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 71 DAY), NULL, NULL FROM users WHERE username = 'sample085';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 250, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 15. Git and GitHub Workshop
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Git and GitHub Workshop', 'Developer Tools', 'Mr. Nathan Uy', 'Commits, branches, pull requests and resolving conflicts.', DATE_ADD(CURDATE(), INTERVAL 34 DAY), '13:00', '17:00', 0, 30, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample071';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample072';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample073';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample074';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample075';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample076';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample077';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample078';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample079';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample080';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample081';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample082';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample083';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample084';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample085';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample086';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample087';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample088';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample089';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 70 DAY), NULL, NULL FROM users WHERE username = 'sample090';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 0, 'Free', 'Paid', CONCAT('SMP-', @r), NOW());

-- 16. HTML and CSS Workshop
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'HTML and CSS Workshop', 'Web Development', 'Ms. Patricia Gomez', 'Semantic pages, flexbox, grid and responsive layouts.', DATE_ADD(CURDATE(), INTERVAL 40 DAY), '09:00', '16:00', 200, 30, 'Upcoming', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample076';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample077';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample078';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample079';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample080';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample081';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample082';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample083';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample084';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample085';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample086';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample087';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample088';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample089';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 69 DAY), NULL, NULL FROM users WHERE username = 'sample090';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample091';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample092';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample093';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample094';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 69 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample095';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 200, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 17. PHP and MySQL Development
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'PHP and MySQL Development', 'Web Development', 'Engr. Victor Dela Cruz', 'Server-side PHP with secure, database-backed forms.', DATE_ADD(CURDATE(), INTERVAL 19 DAY), '08:00', '17:00', 550, 28, 'Rescheduled', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO workshop_schedule_history (workshop_id, old_date, old_start, old_end, old_venue_id, new_date, new_start, new_end, new_venue_id, reason, changed_by, changed_at)
VALUES (@w, DATE_ADD(CURDATE(), INTERVAL 12 DAY), '08:00', '17:00', (SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), DATE_ADD(CURDATE(), INTERVAL 19 DAY), '08:00', '17:00', (SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'Venue maintenance on the original date.', @admin, NOW());
INSERT INTO status_history (entity, workshop_id, old_status, new_status, reason, changed_by, changed_at) VALUES ('workshop', @w, 'Upcoming', 'Rescheduled', 'Sample data', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample081';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample082';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample083';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample084';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample085';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample086';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample087';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample088';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample089';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample090';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample091';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample092';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample093';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample094';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample095';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample096';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample097';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample098';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample099';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 68 DAY), NULL, NULL FROM users WHERE username = 'sample100';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 550, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 18. Digital Marketing Fundamentals
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Digital Marketing Fundamentals', 'Digital Marketing', 'Ms. Regine Mercado', 'Content, search visibility, social campaigns and metrics.', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '10:00', '15:00', 350, 45, 'Rescheduled', NULL, NULL, NULL);
SET @w = LAST_INSERT_ID();
INSERT INTO workshop_schedule_history (workshop_id, old_date, old_start, old_end, old_venue_id, new_date, new_start, new_end, new_venue_id, reason, changed_by, changed_at)
VALUES (@w, DATE_ADD(CURDATE(), INTERVAL 18 DAY), '10:00', '15:00', (SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), DATE_ADD(CURDATE(), INTERVAL 25 DAY), '10:00', '15:00', (SELECT id FROM venues WHERE venue_name = 'Innovation Hub' LIMIT 1), 'Venue maintenance on the original date.', @admin, NOW());
INSERT INTO status_history (entity, workshop_id, old_status, new_status, reason, changed_by, changed_at) VALUES ('workshop', @w, 'Upcoming', 'Rescheduled', 'Sample data', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample086';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample087';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample088';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample089';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample090';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample091';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample092';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample093';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample094';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample095';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample096';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample097';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample098';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample099';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample100';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample001';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample002';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample003';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample004';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Rescheduled', DATE_SUB(NOW(), INTERVAL 67 DAY), NULL, NULL FROM users WHERE username = 'sample005';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 350, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 19. IT Project Management
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 1' LIMIT 1), 'IT Project Management', 'Management', 'Mr. Alfredo Castillo, PMP', 'Scope, schedule, risk and stakeholder communication.', DATE_ADD(CURDATE(), INTERVAL 12 DAY), '09:00', '17:00', 800, 30, 'Cancelled', 'The facilitator is unavailable and no replacement could be arranged.', NOW(), @admin);
SET @w = LAST_INSERT_ID();
INSERT INTO status_history (entity, workshop_id, old_status, new_status, reason, changed_by, changed_at) VALUES ('workshop', @w, 'Upcoming', 'Cancelled', 'Sample data', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample091';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample092';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample093';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample094';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample095';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample096';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample097';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample098';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample099';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample100';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample001';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample002';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample003';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample004';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 66 DAY), NULL, NULL FROM users WHERE username = 'sample005';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample006';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample007';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample008';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample009';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Cancelled', DATE_SUB(NOW(), INTERVAL 66 DAY), 'Participant requested cancellation.', NOW() FROM users WHERE username = 'sample010';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 800, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

-- 20. Introduction to Ethical Hacking
INSERT INTO workshops (venue_id, title, category, instructor, description, event_date, start_time, end_time, fee, max_slots, status, cancel_reason, cancelled_at, cancelled_by)
VALUES ((SELECT id FROM venues WHERE venue_name = 'IT Computer Laboratory 2' LIMIT 1), 'Introduction to Ethical Hacking', 'Cybersecurity', 'Mr. Dominic Flores, CEH', 'Legal, authorized testing methods in an isolated lab.', DATE_ADD(CURDATE(), INTERVAL 18 DAY), '09:00', '16:00', 750, 25, 'Cancelled', 'The facilitator is unavailable and no replacement could be arranged.', NOW(), @admin);
SET @w = LAST_INSERT_ID();
INSERT INTO status_history (entity, workshop_id, old_status, new_status, reason, changed_by, changed_at) VALUES ('workshop', @w, 'Upcoming', 'Cancelled', 'Sample data', @admin, NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 61 DAY), NULL, NULL FROM users WHERE username = 'sample096';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample097';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample098';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample099';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample100';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 61 DAY), NULL, NULL FROM users WHERE username = 'sample001';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample002';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample003';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample004';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample005';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 61 DAY), NULL, NULL FROM users WHERE username = 'sample006';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample007';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample008';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample009';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample010';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 61 DAY), NULL, NULL FROM users WHERE username = 'sample011';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 62 DAY), NULL, NULL FROM users WHERE username = 'sample012';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 63 DAY), NULL, NULL FROM users WHERE username = 'sample013';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 64 DAY), NULL, NULL FROM users WHERE username = 'sample014';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'Pending', 'Unpaid', NULL, NULL);
INSERT INTO registrations (user_id, workshop_id, status, registered_at, cancel_reason, cancelled_at) SELECT id, @w, 'Confirmed', DATE_SUB(NOW(), INTERVAL 65 DAY), NULL, NULL FROM users WHERE username = 'sample015';
SET @r = LAST_INSERT_ID();
INSERT INTO payments (registration_id, amount, payment_method, payment_status, reference_number, payment_date) VALUES (@r, 750, 'GCash', 'Paid', CONCAT('SMP-', @r), NOW());

COMMIT;
