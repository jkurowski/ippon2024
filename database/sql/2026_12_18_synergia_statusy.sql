-- Osiedle Synergia (investment_id = 6): statusy komorek i miejsc postojowych wg maila p. Anny z 18.12.2026.
-- "W sprzedazy pozostaly ponizsze miejsca parkingowe. Komorki lokatorskie juz sa sprzedane wszystkie."
-- Lista w sprzedazy: MG 8-13, 27, 34, 42-51, 54, 70, 75, 93, 117.
-- MG 8 w Synergii nie istnieje (numeracja od 9) - pominiete, pytanie do klientki.
--
-- Status: 1 = Dostepne, 3 = Sprzedane. Zmiana samego statusu nie zapisuje historii cen
-- (PropertyObserver reaguje tylko na cene), wiec UPDATE = to samo co zapis w panelu.
-- Kazdy wiersz zabezpieczony id + nazwa + inwestycja + stary status - puszczony drugi raz nic nie zmieni.
-- Import: mysql --default-character-set=utf8mb4 <baza> < 2026_12_18_synergia_statusy.sql

START TRANSACTION;

-- 1) Komorki lokatorskie - wszystkie sprzedane (5 pozycji, ktore jeszcze byly "Dostepne")
UPDATE `properties` SET `status` = 3, `updated_at` = NOW()
WHERE `investment_id` = 6 AND `type` = 2 AND `status` = 1
  AND `id` IN (444, 454, 461, 462, 477)
  AND `name` IN ('KL C/06', 'KL C/16', 'KL C/23', 'KL C/24', 'KL C/39');

-- 2) Miejsca postojowe dotad "Dostepne", ktorych nie ma na liscie p. Anny -> Sprzedane (10)
UPDATE `properties` SET `status` = 3, `updated_at` = NOW()
WHERE `investment_id` = 6 AND `type` = 3 AND `status` = 1
  AND `id` IN (551, 552, 553, 554, 576, 596, 618, 623, 624, 632)
  AND `name` IN ('MG 28', 'MG 29', 'MG 30', 'MG 31', 'MG 53', 'MG 73', 'MG 95', 'MG 100', 'MG 101', 'MG 109');

-- 3) Miejsca postojowe z listy p. Anny, ktore w panelu byly "Sprzedane" i ukryte -> Dostepne i widoczne (7)
--    Cena zostaje z panelu (40 000 zl, jak pozostale miejsca).
UPDATE `properties` SET `status` = 1, `active` = 1, `updated_at` = NOW()
WHERE `investment_id` = 6 AND `type` = 3 AND `status` = 3
  AND `id` IN (532, 533, 534, 535, 536, 550, 616)
  AND `name` IN ('MG 9', 'MG 10', 'MG 11', 'MG 12', 'MG 13', 'MG 27', 'MG 93');

-- Kontrola: powinno byc 0 komorek i 22 miejsca "Dostepne"
SELECT `type`, COUNT(*) AS dostepne, GROUP_CONCAT(`name` ORDER BY `number_order` SEPARATOR ', ') AS lista
FROM `properties` WHERE `investment_id` = 6 AND `type` IN (2, 3) AND `status` = 1 GROUP BY `type`;

COMMIT;
