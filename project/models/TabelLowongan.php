<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModel.php';
require_once __DIR__ . '/Lowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host,$db_name, $username,$password);
    }

    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],$row['posisi'],
            (int)$row['jumlah']
        );
    }

    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY id ASC";
        $this->executeQuery($query);
        $rows =$this->getAllResult();

        $list = [];
        foreach ($rows as $row) {$list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {$query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, [":id" => $id]);
        $rows =$this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $posisi, int $jumlah): void {$query = "INSERT INTO lowongan (posisi, jumlah) VALUES (:posisi, :jumlah)";
        $this->executeQuery($query, [
            ":posisi" => $posisi,
            ":jumlah" => $jumlah
        ]);
    }

    public function updateLowongan(int $id, string$posisi, int $jumlah): void {$query = "UPDATE lowongan SET posisi = :posisi, jumlah = :jumlah WHERE id = :id";
        $this->executeQuery($query, [
            ":id" => $id,
            ":posisi" => $posisi,
            ":jumlah" => $jumlah
        ]);
    }

    public function deleteLowongan(int $id): void {$query = "DELETE FROM lowongan WHERE id = :id";
        $this->executeQuery($query, [":id" => $id]);
    }
}
?>