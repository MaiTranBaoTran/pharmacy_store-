
<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Medicine.php';
require_once __DIR__ . '/../models/Batch.php';

class MedicineController
{
    public function index() 
    {
        Auth::requireLogin();

        $keyword = trim($_GET['keyword'] ?? '');
        $page = (int)($_GET['page'] ?? 1);
        $page = $page > 0 ? $page : 1;

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $medicines = Medicine::searchPaginate($keyword, $limit, $offset);
        $total = Medicine::countSearch($keyword);
        $totalPages = (int)ceil($total / $limit);
        $stockMap = Batch::stockAll();

        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/medicine/index.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function create() 
    {
        Auth::requireLogin();

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $unit = trim($_POST['unit'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
            $expiryDate = trim($_POST['expiry_date'] ?? '');
            $importPrice = (float)($_POST['import_price'] ?? 0);

            $description = trim($_POST['description'] ?? '');
            $uses = trim($_POST['uses'] ?? '');
            $dosage = trim($_POST['dosage'] ?? '');
            $note = trim($_POST['note'] ?? '');

            if (
                $name === '' ||
                $unit === '' ||
                $price < 0 ||
                $stockQuantity < 0 ||
                $expiryDate === '' ||
                $importPrice < 0
            ) {
                $error = 'Vui lòng nhập đầy đủ thông tin hợp lệ.';
            } else {
                $created = Medicine::create([
                    'name' => $name,
                    'unit' => $unit,
                    'price' => $price,
                    'description' => $description,
                    'uses' => $uses,
                    'dosage' => $dosage,
                    'note' => $note
                ]);

                if ($created) {
                    $pdo = Database::pdo();
                    $medicineId = (int)$pdo->lastInsertId();

                    if ($medicineId > 0) {
                        Batch::create([
                            'medicine_id' => $medicineId,
                            'quantity' => $stockQuantity,
                            'expiry_date' => $expiryDate,
                            'import_price' => $importPrice
                        ]);
                    }

                    header('Location: /pharmacy/public/medicine/index');
                    exit;
                } else {
                    $error = 'Không thể thêm thuốc mới.';
                }
            }
        }

        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/medicine/create.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function edit()
    {
        Auth::requireLogin();

        $error = null;
        $medicine = null;
        $batch = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $batchId = (int)($_POST['batch_id'] ?? 0);

            $name = trim($_POST['name'] ?? '');
            $unit = trim($_POST['unit'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
            $expiryDate = trim($_POST['expiry_date'] ?? '');
            $importPrice = (float)($_POST['import_price'] ?? 0);

            $description = trim($_POST['description'] ?? '');
            $uses = trim($_POST['uses'] ?? '');
            $dosage = trim($_POST['dosage'] ?? '');
            $note = trim($_POST['note'] ?? '');

            if (
                $id <= 0 ||
                $name === '' ||
                $unit === '' ||
                $price < 0 ||
                $stockQuantity < 0 ||
                $expiryDate === '' ||
                $importPrice < 0
            ) {
                $error = 'Thông tin cập nhật không hợp lệ.';
                $medicine = Medicine::find($id);
                $batch = Batch::findLatestByMedicineId($id);
            } else {
                Medicine::update($id, [
                    'name' => $name,
                    'unit' => $unit,
                    'price' => $price,
                    'description' => $description,
                    'uses' => $uses,
                    'dosage' => $dosage,
                    'note' => $note
                ]);

                if ($batchId > 0) {
                    Batch::update($batchId, [
                        'quantity' => $stockQuantity,
                        'expiry_date' => $expiryDate,
                        'import_price' => $importPrice
                    ]);
                } else {
                    Batch::create([
                        'medicine_id' => $id,
                        'quantity' => $stockQuantity,
                        'expiry_date' => $expiryDate,
                        'import_price' => $importPrice
                    ]);
                }

                header('Location: /pharmacy/public/medicine/index');
                exit;
            }
        } else {
            $id = (int)($_GET['id'] ?? 0);
            $medicine = Medicine::find($id);

            if (!$medicine) {
                header('Location: /pharmacy/public/medicine/index');
                exit;
            }

            $batch = Batch::findLatestByMedicineId($id);
        }

        $user = Auth::user();

        ob_start();
        require __DIR__ . '/../views/medicine/edit.php';
        $content = ob_get_clean();

        if (($user['role'] ?? '') === 'admin') {
            require __DIR__ . '/../views/layouts/admin.php';
        } else {
            require __DIR__ . '/../views/layouts/user.php';
        }
    }

    public function delete()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id > 0) {
                if (method_exists('Batch', 'deleteByMedicineId')) {
                    Batch::deleteByMedicineId($id);
                }

                Medicine::delete($id);
            }
        }

        header('Location: /pharmacy/public/medicine/index');
        exit;
    }
}