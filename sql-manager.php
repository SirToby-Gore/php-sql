<?php

class SQLManager {
    private mysqli $connection;

    function __construct(string $host, string $username, string $password, string $database) {
        
        $connection = mysqli_connect(
            hostname: $host,
            username: $username,
            password: $password,
            database: $database 
        );
    
        if (!$connection) {
            throw new Exception(message: 'Could not connect: ' . mysqli_error(mysql: $connection));
        } else{
            $this->connection = $connection;
        };
    }
    
    public function insert(string $table, string ...$keys, string ...$values): bool {
        $cleaned_keys = [];
        foreach ($keys as $key) {
            $cleaned_keys[] = $this->connection->real_escape_string(string: $key);
        }
        $keys = implode(separator: ', ', array: $cleaned_keys);
        $cleaned_values = [];
        foreach ($values as $value) {
            $cleaned_values[] = $this->connection->real_escape_string(string: $value);
        }
        $values = implode(separator: ', ', array: $cleaned_values);
        $query = "INSERT INTO $table ($keys) VALUES ($values)";
        return $this->connection->query(query: $query);
    }

    public function delete_table(string $table): bool {
        $query = "DROP TABLE $table";
        return $this->connection->query(query: $query);
    }

    public function drop_item(string $table, string $key, string $value): bool {
        $query = "DELETE FROM $table WHERE {$this->connection->real_escape_string(string: $key)} = {$this->connection->real_escape_string(string: $value)}";
        return $this->connection->query(query: $query);
    }

    public function select(string $table, string $key): SQLManagerResult {
        $query = "SELECT {$this->connection->real_escape_string(string: $key)} FROM $table";
        return new SQLManagerResult($this->connection->query(query: $query->fetch_assoc()));
    }
}

class SQLManagerResult {
    private array $result;

    function __construct(array $result) {
        $this->result = $result;
    }

    function __array(): mixed {
        return $this->result->fetch_assoc();    
    }

    public function where(string $key, string $value): SQLManagerResult {
        return new SQLManagerResult(
            $this->result->query(
                "SELECT * WHERE {$this->connection->real_escape_string(string: $key)} = {$this->connection->real_escape_string(string: $value)}"
            )
        );
        // nerd
    }
}
