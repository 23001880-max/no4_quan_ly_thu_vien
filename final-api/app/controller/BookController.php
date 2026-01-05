<?php
/**
 * BookController.php
 * Xử lý các nghiệp vụ liên quan đến sách
 * Người làm: No3, No4, No5, No12
 */

require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../common/helper.php';
require_once __DIR__ . '/../model/Book.php';

class BookController {
	private $db;
	private $bookModel;

	public function __construct() {
		$database = new Database();
		$this->db = $database->getConnection();
		$this->bookModel = new Book($this->db);
	}

	/**
	 * No4 - Xử lý thêm sách mới
	 * Method: POST
	 * Endpoint: /final-api/books.php?action=create
	 */
	public function create() {
		try {
			// Lấy dữ liệu từ request
			$data = [
				'name' => inputClean($_POST['name'] ?? ''),
				'category' => inputClean($_POST['category'] ?? ''),
				'author' => inputClean($_POST['author'] ?? ''),
				'quantity' => intval($_POST['quantity'] ?? 0),
				'description' => inputClean($_POST['description'] ?? ''),
				'avatar' => null
			];

			// Validate dữ liệu
			if (empty($data['name'])) {
				sendResponse(400, "Tên sách không được để trống");
			}

			if (empty($data['author'])) {
				sendResponse(400, "Tác giả không được để trống");
			}

			if ($data['quantity'] < 0) {
				sendResponse(400, "Số lượng phải lớn hơn hoặc bằng 0");
			}

			// Kiểm tra sách đã tồn tại chưa
			if ($this->bookModel->no4_checkBookExists($data['name'], $data['author'])) {
				sendResponse(409, "Sách này đã tồn tại trong hệ thống");
			}

			// Xử lý upload ảnh (nếu có)
			if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
				$uploadResult = $this->no4_uploadAvatar($_FILES['avatar']);
				if ($uploadResult['success']) {
					$data['avatar'] = $uploadResult['filename'];
				} else {
					sendResponse(400, $uploadResult['message']);
				}
			}

			// Thêm sách vào database
			$bookId = $this->bookModel->no4_insertBook($data);

			if ($bookId) {
				sendResponse(201, "Thêm sách thành công", [
					'id' => $bookId,
					'name' => $data['name']
				]);
			} else {
				sendResponse(500, "Thêm sách thất bại");
			}

		} catch (Exception $e) {
			sendResponse(500, "Lỗi: " . $e->getMessage());
		}
	}

	/**
	 * No4 - Hàm xử lý upload ảnh bìa sách
	 * @param array $file - File từ $_FILES['avatar']
	 * @return array - Kết quả upload
	 */
	private function no4_uploadAvatar($file) {
		// Các loại file được phép
		$allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
		$maxSize = 5 * 1024 * 1024; // 5MB

		// Kiểm tra loại file
		if (!in_array($file['type'], $allowedTypes)) {
			return [
				'success' => false,
				'message' => 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF)'
			];
		}

		// Kiểm tra kích thước
		if ($file['size'] > $maxSize) {
			return [
				'success' => false,
				'message' => 'File ảnh không được vượt quá 5MB'
			];
		}

		// Tạo tên file unique
		$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
		$filename = 'book_' . uniqid() . '_' . time() . '.' . $extension;
		$uploadPath = UPLOAD_PATH . $filename;

		// Tạo thư mục nếu chưa tồn tại
		if (!is_dir(UPLOAD_PATH)) {
			mkdir(UPLOAD_PATH, 0755, true);
		}

		// Upload file
		if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
			return [
				'success' => true,
				'filename' => $filename
			];
		} else {
			return [
				'success' => false,
				'message' => 'Upload file thất bại'
			];
		}
	}
}

