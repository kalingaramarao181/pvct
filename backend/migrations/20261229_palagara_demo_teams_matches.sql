-- Demo data for Palagara Village Crickt Tornament.
-- Safe to run more than once: existing teams, players and matches are reused.
START TRANSACTION;
SET @tournament_id=(SELECT id FROM tournaments WHERE name='Palagara Village Crickt Tornament' ORDER BY id DESC LIMIT 1);
SET @season_id=(SELECT id FROM tournament_seasons WHERE tournament_id=@tournament_id ORDER BY id DESC LIMIT 1);
SET @admin_id=(SELECT id FROM users WHERE email='admin@pvct.local' LIMIT 1);

INSERT INTO venues(name,village,address)
SELECT 'Palagara Cricket Ground','Palagara','Main village ground'
WHERE NOT EXISTS(SELECT 1 FROM venues WHERE name='Palagara Cricket Ground' AND village='Palagara');
SET @venue_id=(SELECT id FROM venues WHERE name='Palagara Cricket Ground' AND village='Palagara' LIMIT 1);

INSERT INTO teams(owner_id,tournament_id,captain_id,team_name,village,district,description,contact_number,status)
SELECT @admin_id,@tournament_id,@admin_id,'Palagara Strikers','Palagara','Bapatla','Demo village team for PVCT 2027','9000000001','active' WHERE NOT EXISTS(SELECT 1 FROM teams WHERE tournament_id=@tournament_id AND team_name='Palagara Strikers');
INSERT INTO teams(owner_id,tournament_id,captain_id,team_name,village,district,description,contact_number,status)
SELECT @admin_id,@tournament_id,@admin_id,'Chintapalli Challengers','Chintapalli','Bapatla','Demo village team for PVCT 2027','9000000002','active' WHERE NOT EXISTS(SELECT 1 FROM teams WHERE tournament_id=@tournament_id AND team_name='Chintapalli Challengers');
INSERT INTO teams(owner_id,tournament_id,captain_id,team_name,village,district,description,contact_number,status)
SELECT @admin_id,@tournament_id,@admin_id,'Kothapeta Kings','Kothapeta','Bapatla','Demo village team for PVCT 2027','9000000003','active' WHERE NOT EXISTS(SELECT 1 FROM teams WHERE tournament_id=@tournament_id AND team_name='Kothapeta Kings');
INSERT INTO teams(owner_id,tournament_id,captain_id,team_name,village,district,description,contact_number,status)
SELECT @admin_id,@tournament_id,@admin_id,'Ramapuram Royals','Ramapuram','Bapatla','Demo village team for PVCT 2027','9000000004','active' WHERE NOT EXISTS(SELECT 1 FROM teams WHERE tournament_id=@tournament_id AND team_name='Ramapuram Royals');

INSERT INTO players(player_code,full_name,age,phone,identity_key,village,batting_style,bowling_style)
SELECT x.code,x.name,x.age,x.phone,SHA2(CONCAT(LOWER(x.name),'|',x.age,'|',x.phone),256),x.village,'right-hand','right-arm-medium'
FROM (SELECT '710001' code,'Ravi Kumar' name,28 age,'9100000001' phone,'Palagara' village UNION ALL SELECT '710002','Suresh Naidu',25,'9100000002','Palagara' UNION ALL SELECT '710003','Vamsi Krishna',23,'9100000003','Palagara' UNION ALL SELECT '710004','Naveen Reddy',29,'9100000004','Palagara' UNION ALL SELECT '710005','Kiran Babu',21,'9100000005','Palagara' UNION ALL SELECT '720001','Mohan Rao',31,'9100000011','Chintapalli' UNION ALL SELECT '720002','Prasad Kumar',26,'9100000012','Chintapalli' UNION ALL SELECT '720003','Ashok Teja',24,'9100000013','Chintapalli' UNION ALL SELECT '720004','Ramesh Babu',30,'9100000014','Chintapalli' UNION ALL SELECT '720005','Lokesh Varma',22,'9100000015','Chintapalli' UNION ALL SELECT '730001','Hari Prasad',27,'9100000021','Kothapeta' UNION ALL SELECT '730002','Gopi Naidu',25,'9100000022','Kothapeta' UNION ALL SELECT '730003','Sai Charan',20,'9100000023','Kothapeta' UNION ALL SELECT '730004','Raju Babu',33,'9100000024','Kothapeta' UNION ALL SELECT '730005','Manoj Kumar',23,'9100000025','Kothapeta' UNION ALL SELECT '740001','Ravi Teja',29,'9100000031','Ramapuram' UNION ALL SELECT '740002','Anil Kumar',26,'9100000032','Ramapuram' UNION ALL SELECT '740003','Bharat Rao',24,'9100000033','Ramapuram' UNION ALL SELECT '740004','Dileep Varma',31,'9100000034','Ramapuram' UNION ALL SELECT '740005','Chandu Babu',22,'9100000035','Ramapuram') x
WHERE NOT EXISTS(SELECT 1 FROM players p WHERE p.player_code=x.code);

INSERT INTO team_registrations(season_id,team_id,captain_id,status,amount_due)
SELECT @season_id,t.id,@admin_id,'approved',0 FROM teams t WHERE t.tournament_id=@tournament_id AND t.team_name IN('Palagara Strikers','Chintapalli Challengers','Kothapeta Kings','Ramapuram Royals') AND NOT EXISTS(SELECT 1 FROM team_registrations r WHERE r.season_id=@season_id AND r.team_id=t.id);

INSERT INTO team_players(registration_id,season_id,team_id,player_id,jersey_number,playing_role,position,is_wicketkeeper)
SELECT r.id,@season_id,t.id,p.id,MOD(p.id,99)+1,CASE WHEN MOD(p.id,3)=0 THEN 'bowler' WHEN MOD(p.id,3)=1 THEN 'batter' ELSE 'all-rounder' END,MOD(p.id,11)+1,IF(MOD(p.id,5)=0,1,0)
FROM teams t JOIN team_registrations r ON r.team_id=t.id AND r.season_id=@season_id JOIN players p ON p.village=t.village
WHERE t.tournament_id=@tournament_id AND NOT EXISTS(SELECT 1 FROM team_players tp WHERE tp.team_id=t.id AND tp.player_id=p.id);

SET @a=(SELECT id FROM teams WHERE tournament_id=@tournament_id AND team_name='Palagara Strikers');SET @b=(SELECT id FROM teams WHERE tournament_id=@tournament_id AND team_name='Chintapalli Challengers');SET @c=(SELECT id FROM teams WHERE tournament_id=@tournament_id AND team_name='Kothapeta Kings');SET @d=(SELECT id FROM teams WHERE tournament_id=@tournament_id AND team_name='Ramapuram Royals');
INSERT INTO matches(season_id,team_a_id,team_b_id,venue_id,scheduled_at,overs_per_innings,status,round_number,published,version)
SELECT @season_id,@a,@b,@venue_id,'2027-01-10 09:00:00',20,'scheduled',1,1,0 WHERE NOT EXISTS(SELECT 1 FROM matches WHERE season_id=@season_id AND team_a_id=@a AND team_b_id=@b);
INSERT INTO matches(season_id,team_a_id,team_b_id,venue_id,scheduled_at,overs_per_innings,status,round_number,published,version)
SELECT @season_id,@c,@d,@venue_id,'2027-01-10 14:00:00',20,'scheduled',1,1,0 WHERE NOT EXISTS(SELECT 1 FROM matches WHERE season_id=@season_id AND team_a_id=@c AND team_b_id=@d);
INSERT INTO matches(season_id,team_a_id,team_b_id,venue_id,scheduled_at,overs_per_innings,status,round_number,published,version)
SELECT @season_id,@a,@c,@venue_id,'2027-01-17 09:00:00',20,'scheduled',2,1,0 WHERE NOT EXISTS(SELECT 1 FROM matches WHERE season_id=@season_id AND team_a_id=@a AND team_b_id=@c);
INSERT INTO matches(season_id,team_a_id,team_b_id,venue_id,scheduled_at,overs_per_innings,status,round_number,published,version)
SELECT @season_id,@b,@d,@venue_id,'2027-01-17 14:00:00',20,'scheduled',2,1,0 WHERE NOT EXISTS(SELECT 1 FROM matches WHERE season_id=@season_id AND team_a_id=@b AND team_b_id=@d);
COMMIT;
