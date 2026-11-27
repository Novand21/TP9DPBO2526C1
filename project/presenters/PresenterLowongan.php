<?php
require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $posisi = htmlspecialchars($lowongan->getPosisi());
        $jumlah = number_format($lowongan->getJumlah()) . ' Orang';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$posisi}</strong></td>
            <td>{$jumlah}</td>
            <td class='col-actions'>
                <a href='index.php?tab=lowongan&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='tab' value='lowongan'>
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);
        $rowsHtml = '';

        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="4" style="text-align:center; color:#6b7280; padding:24px;">
            Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }
        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: index.php?tab=lowongan");
                exit();
            }
            $formData = [
                'id' => $lowongan->getId(),
                'posisi' => $lowongan->getPosisi(),
                'jumlah' => $lowongan->getJumlah()
            ];

            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }
        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", []);
    }

    public function tambahLowongan(string $posisi, int $jumlah): void {
        $this->model->addLowongan($posisi, $jumlah);
        header("Location: index.php?tab=lowongan");
        exit();
    }

    public function ubahLowongan(int $id, string $posisi, int $jumlah): void {
        $this->model->updateLowongan($id, $posisi, $jumlah);
        header("Location: index.php?tab=lowongan");
        exit();
    }

    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
        header("Location: index.php?tab=lowongan");
        exit();
    }
}
?>