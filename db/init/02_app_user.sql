-- Лабораторна робота № 6. Крок 5: обліковий запис застосунку 

CREATE USER IF NOT EXISTS 'app_sec'@'%' IDENTIFIED BY 'change_me_strong_password';
REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'app_sec'@'%';
GRANT SELECT ON secdemo.users TO 'app_sec'@'%';
GRANT UPDATE (balance) ON secdemo.users TO 'app_sec'@'%';
GRANT SELECT ON secdemo.students TO 'app_sec'@'%';
GRANT SELECT, INSERT ON secdemo.messages TO 'app_sec'@'%';
