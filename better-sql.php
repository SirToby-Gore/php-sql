<?php

class SQL {

    private mysqli $connection;

    public function __connect(string $host = 'localhost', string $user = 'local', string $password = 'password', string $database = 'music'): void {
        $this->connection = mysqli_connect(
            hostname: $host,
            username: $user,
            password: $password,
            database: $database
        );
    }

    public function query(string $query): void {
        $query = $this->clean_query(query: $query);

        $this->connection->query(query: $query);	
    }

    public function fetch(string $query): array {	
        $query = $this->clean_query(query: $query);

        return $this->connection->query(query: $query)->fetch_assoc();
    }

    public function clean_query(string $query): string {
        return $this->connection->real_escape_string(string: $query);
    }
}

?>