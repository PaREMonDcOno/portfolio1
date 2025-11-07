CREATE TABLE task (
    id SERIAL PRIMARY KEY,
    description VARCHAR(50) NOT NULL,
    completed BOOLEAN DEFAULT FALSE
);

INSERT INTO task(description,completed) values ('tarefa de casa',false);
select * from task;