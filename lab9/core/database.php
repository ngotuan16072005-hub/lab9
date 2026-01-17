<?php
class Database {
    public static function connect() {
        return new mysqli("localhost", "root", "", "it3220_php");
    }
}
