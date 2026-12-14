<?php
Flight::route("GET /", function () { $pdo = Flight::get("pdo"); $ok = $pdo->query("SELECT 1")->fetchColumn(); Flight::json(["status" => "ok", "db" => (int) $ok]); });
