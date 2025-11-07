
create table Persoana(
    id_p int NOT NULL,
    nume varchar (30) not null,
    email varchar (50) not null,
    adresa varchar (50) not null);

create table Contract_j(
    id_cj int not null,
    data date not null,
    obiect varchar (50) not null,
    nr_pagini int not null,
    id_client int not null,
    id_avocat int not null,
    onorar int);

create table Contract_m(
    id_cm int not null,
    data date not null,
    functie varchar (30) not null,
   salar_baza int not null, 
   comision int(5),
   id_angajat int not null);

create table Rata(
    id_cj int not null,
    id_r int not null,
    data date not null,
    suma int not null);

alter table Persoana
add constraint pK_Persoana primary key (id_p);
alter table Contract_j
add constraint pK_Contract_j primary key (id_cj);
alter table Contract_m
add constraint pK_Contract_m primary key (id_cm);
alter table Rata
add constraint pK_Rata primary key (id_cj, id_r);
alter table Contract_j
add constraint fk_Contract_j_id_client foreign key (id_client) references Persoana(id_p);
alter table Contract_j
add constraint fk_Contract_j_id_avocat foreign key (id_avocat) references Persoana(id_p);
alter table Contract_m
add constraint fk_Contract_m_id_angajat foreign key (id_angajat) references Persoana(id_p);
alter table Rata
add constraint fk_Rata_id_cj foreign key (id_cj) references Contract_j(id_cj);

alter table Contract_j
add tva int not null;



alter table Contract_j
add constraint onorar_ck check (onorar between 100 and 20000);
alter table contract_m
add constraint comision_ck check ((functie <> 'avocat' and comision is null) or (functie = 'avocat' and comision is not null));

--inserare in tabela Persoana

insert into Persoana (id_p, nume, email, adresa)
values (1, 'John Doe', 'john@example.com', 'Strada Exemplu');
insert into Persoana (id_p, nume, email, adresa)
values  (2, 'Jane Smith', 'jane@example.com', 'Strada Test');
insert into Persoana (id_p, nume, email, adresa)
values (3, 'Alex Johnson', 'alex@example.com', 'Strada Principală');
insert into Persoana (id_p, nume, email, adresa)
values (4, 'Emma Brown', 'emma@example.com', 'Strada Centrală');
insert into Persoana (id_p, nume, email, adresa)
values (5, 'Michael Williams', 'michael@example.com', 'Strada Mare');
insert into Persoana (id_p, nume, email, adresa)
values (6, 'Sophia Miller', 'sophia@example.com', 'Strada Mică');
insert into Persoana (id_p, nume, email, adresa)
values (7, 'William Davis', 'william@example.com', 'Strada Semicirculară');
insert into Persoana (id_p, nume, email, adresa)
values (8, 'Olivia Garcia', 'olivia@example.com', 'Strada Lungă');
insert into Persoana (id_p, nume, email, adresa)
values (9, 'James Rodriguez', 'james@example.com', 'Strada Fericirii');
insert into Persoana (id_p, nume, email, adresa)
values (10, 'Emily Martinez', 'emily@example.com', 'Strada Frumoasă');
insert into Persoana (id_p, nume, email, adresa)
values (13, 'Ionescu George', 'geo@example.com', 'Strada Rosie');


--inserare in tabela Contract_j

insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (1,str_to_date('10-Dec-2022','%d-%b-%Y'),'Consultanta imobiliara', 5, 10, 1, 19, 500);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (2,str_to_date('15-Jan-2021','%d-%b-%Y'),'Redactare testament', 5, 9, 13, 19, 200);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (3,str_to_date('17-Jun-2022','%d-%b-%Y'),'Asistenta in litigii de proprietate', 7, 8, 3, 20, 250);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (4,str_to_date('13-Jun-2023','%d-%b-%Y'),'Consultanta fiscala', 4, 7, 13, 20, 500);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (5,str_to_date('31-Jan-2023','%d-%b-%Y'),'Redactare contract vanzare-cumparare', 10, 6, 5, 20, 750);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (6,str_to_date('24-May-2022','%d-%b-%Y'),'Consultanta in dreptul mediului', 7, 5, 13, 19, 1000);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (123,str_to_date('28-Sep-2023','%d-%b-%Y'),'Divort', 7, 5, 13, 19, 1500);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (7,str_to_date('12-Oct-2023','%d-%b-%Y'),'Consultanta fiscala', 4, 2, 1, 19, 1500);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (8,str_to_date('14-Oct-2021','%d-%b-%Y'),'Consultanta fiscala', 7, 2, 1, 19, 800);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (9,str_to_date('03-Nov-2021','%d-%b-%Y'),'Asistenta in litigii', 5, 1, 1, 19, 500);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (10,str_to_date('04-Dec-2021','%d-%b-%Y'),'Asistenta in litigii', 5, 1, 8, 19, 1620);
insert into Contract_j (id_cj, data, obiect, nr_pagini, id_client, id_avocat, tva, onorar)
values (11,str_to_date('22-Aug-2023','%d-%b-%Y'),'Asistenta juridica', 16, 1, 8, 19, 1620);

--inserare in tabela Contract_m

insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (1, str_to_date('17-Sep-2004','%d-%b-%Y'), 'angajat', 3500, NULL, 1 );
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (2, str_to_date('12-Apr-2020','%d-%b-%Y'), 'angajat', 4200, NULL, 2);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (3, str_to_date('20-Apr-2020','%d-%b-%Y'), 'angajat', 3700, NULL, 3);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (4, str_to_date('24-Aug-2022','%d-%b-%Y'), 'angajat', 4500, NULL, 13);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (5, str_to_date('28-Feb-2022','%d-%b-%Y'), 'angajat', 7000, NULL, 5);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (6,str_to_date( '28-Feb-2023','%d-%b-%Y'), 'avocat', 7000, 40, 6);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (7, str_to_date('02-Mar-2006','%d-%b-%Y'), 'avocat', 12000, 40, 13);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (8, str_to_date('05-Apr-2022','%d-%b-%Y'), 'avocat', 15000, 40, 13);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (9, str_to_date('04-Apr-2010','%d-%b-%Y'), 'avocat', 9500, 40, 13);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (11, str_to_date('04-Apr-2021','%d-%b-%Y'), 'client', 9500, NULL, 5);
insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (14, str_to_date('16-Apr-2022','%d-%b-%Y'), 'client', 6000, NULL, 2);

--inserare in tabela Rata

insert into Rata (id_cj, id_r, data, suma)
values (1, 1, str_to_date('12-Aug-2022','%d-%b-%Y'), 45500);
insert into Rata (id_cj, id_r, data, suma)
values (2, 2, str_to_date('15-Jan-2022','%d-%b-%Y'), 76000);
insert into Rata (id_cj, id_r, data, suma)
values (3, 3, str_to_date('05-Jul-2022','%d-%b-%Y'), 2000);
insert into Rata (id_cj, id_r, data, suma)
values (4, 2, str_to_date('15-Sep-2022','%d-%b-%Y'), 20000);
insert into Rata (id_cj, id_r, data, suma)
values (5, 3, str_to_date('18-Feb-2022','%d-%b-%Y'), 50000);
insert into Rata (id_cj, id_r, data, suma)
values (6, 4, str_to_date('25-Apr-2022','%d-%b-%Y'), 10000);
insert into Rata (id_cj, id_r, data, suma)
values (7, 3, str_to_date('22-Oct-2022','%d-%b-%Y'), 15000);
insert into Rata (id_cj, id_r, data, suma)
values (8, 4, str_to_date('12-Aug-2022','%d-%b-%Y'), 5000);
insert into Rata (id_cj, id_r, data, suma)
values (9, 5, str_to_date('30-Sep-2022','%d-%b-%Y'), 15000);
insert into  Rata (id_cj, id_r, data, suma)
values (10, 6, str_to_date('01-Jan-2023','%d-%b-%Y'), 25000);

--05.03
--a)
select *
from Contract_j
where extract (year from data) = 2023 and obiect = 'Asistenta juridica' and nr_pagini between 10 and 20;
--b) 
select *
from Contract_m
where comision = 40
order by salar_baza desc;
--05.04
--a) 
select p_client.nume as nume_client
from Contract_j cj
join Persoana p_client on cj.id_client = p_client.id_p
join Persoana p_avocat on cj.id_avocat = p_avocat.id_p
where p_avocat.nume = 'Ionescu George';
--b)
 select distinct a.id_cj as "Contract1",
                a.id_r as "Nr Rata",
                a.data,
                a.suma,
                b.id_cj as "Contract2",
                case when mod((select max(id_r) from rata a where a.id_cj = b.id_cj), 2) = 1 then NULL else b.id_r end as "Nr Rata",
                case when mod((select max(id_r) from rata a where a.id_cj = b.id_cj), 2) = 1 then NULL else b.data end as "Data",
                case when mod((select max(id_r) from rata a where a.id_cj = b.id_cj), 2) = 1 then NULL else b.suma end as "Suma"
from rata a
inner join rata b on a.id_cj = b.id_cj
where a. id_r > 0 and a.id_r < b.id_r and a.id_r = b.id_r - 1
order by a.id_cj, a.id_r;

--05.05

--a) 
select *
from Contract_j cj1
where obiect = 'Asistenta juridica'
and exists ( select 1 from Contract_j cj2
where cj2.id_cj = 123 and cj1.onorar > cj2.onorar);
--b) 
select p.nume
from Persoana p
where p.id_p in ( select c1.id_avocat from Contract_j c1
where c1.obiect = 'Asistenta juridica'
and not exists ( select 1 from Contract_j c2
where c2.id_avocat = c1.id_avocat and c2.id_cj <> c1.id_cj and c2.obiect = 'Asistenta juridica'));

--05.06

--a)
 select id_angajat AS "id_Avocat", AVG(salar_baza) AS "Medie_Salar_2023"
from Contract_m
where functie = 'avocat'
and extract(year from data) = 2023
group by id_angajat;

--b)
 select cj.id_cj from Contract_j cj
left join Rata r on cj.id_cj = r.id_cj
group by cj.id_cj, cj.onorar
having coalesce(sum(r.suma), 0) < cj.onorar;

--05.07

--a)
 insert into Contract_m (id_cm, data, functie, salar_baza, comision, id_angajat)
values (80, to_date('01-SEP-2023', 'DD-MON-YYYY'), 'avocat', 10000, 12.5, 13);
--b) 
delete from Contract_j
where data < add_months(to_date('01-SEP-2023', 'DD-MON-YYYY'), -12) 
and id_cj not in (select id_cj from Rata);
--c)
update Contract_m
set salar_baza = salar_baza * 1.02
where functie = 'avocat' 
and extract(year from SYSDATE) - extract(year from data) > 5;

--05.08

create table Exceptii (
    id_cj NUMBER,
    id_r NUMBER,
    data DATE,
    suma NUMBER,
    natura_exceptiei VARCHAR2(100))
create or replace procedure AdaugaExceptii as
begin
    for rate_rec in (select r.*, cj.data AS data_contract, cj.onorar  from Rata r
                     join Contract_j cj on r.id_cj = cj.id_cj) 
    loop
        if rate_rec.data <= rate_rec.data_contract or rate_rec.suma > rate_rec.onorar then
            insert into Exceptii (id_cj, id_r, data, suma, natura_exceptiei)
            values (rate_rec.id_cj, rate_rec.id_r, rate_rec.data, rate_rec.suma, 'Data nu este ulterioară sau suma depășește valoarea contractului');
        end if;
    end loop;
    commit;
end;

--05.09

--a) 
create or replace trigger check_salary_increase
before update on Contract_m
for each row
declare
begin
    if :NEW.salar_baza <= :OLD.salar_baza then
        RAISE_APPLICATION_ERROR(-20001, 'Noul salar de bază trebuie să fie mai mare decât cel precedent.');
    end if;
end;

--b)
insert into Persoana (id_p, nume, email, adresa)
values (11, 'Andrei Vasile', 'andrei@mail.com', 'Strada 1 Mai')
CREATE VIEW Clienti_Vasile_Andrei AS 
SELECT id_client, b.nume nume_client, b.email, b.adresa, id_cj, data, obiect,
 onorar, nr_pagini
FROM Persoana a, Conctract_j c, Persoana b
WHERE a.nume = ‘Andrei Vasile’ AND
 c.id_avocat = a.id_p AND
 b.id_p = c.id_client; 
create or replace trigger add_view
instead of insert
on Clienti_Vasile_Andrei
for each row
declare
    v_id_client Clienti_Vasile_Andrei.id_client%TYPE;
    v_nume_client Clienti_Vasile_Andrei.nume_client%TYPE;
   begin
       v_id_client := :NEW.id_client;
    v_nume_client := :NEW.nume_client;
        insert into Persoana(id_p, nume, email, adresa)
    values(v_id_client, v_nume_client, 'ionpop@mail.com', 'Strada Avram Iancu');
    end;
