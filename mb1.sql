create table mb1(
    id varchar(15) not null,
    pass varchar(15) not null,
    name varchar(8) not null,
    hp varchar(20),
    email varchar(50),
    primary key(id)
)engine=innoDB charset=utf8;