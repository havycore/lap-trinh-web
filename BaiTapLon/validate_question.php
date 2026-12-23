<?php
header("Content-Type: application/json; charset=UTF-8");

// Chỉ nhận phương thức POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Phương thức không hợp lệ."
    ]);
    exit;
}

// Nhận dữ liệu JSON
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra dữ liệu nhận được
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "errors" => [
            "form" => "Dữ liệu gửi lên không hợp lệ."
        ]
    ]);
    exit;
}

$errors = [];

// Lấy và chuẩn hóa dữ liệu
$topic = trim($data["topic"] ?? "");
$question = trim($data["q"] ?? "");
$a = trim($data["a"] ?? "");
$b = trim($data["b"] ?? "");
$c = trim($data["c"] ?? "");
$d = trim($data["d"] ?? "");
$answer = strtoupper(trim($data["ans"] ?? ""));

// Kiểm tra chủ đề
$topics = [
    "Lập trình Web",
    "Cơ sở dữ liệu",
    "Mạng máy tính",
    "Cấu trúc dữ liệu"
];

if (!in_array($topic, $topics, true)) {
    $errors["topic"] = "Vui lòng chọn chủ đề hợp lệ.";
}

// Kiểm tra nội dung câu hỏi
if ($question === "") {
    $errors["q"] = "Vui lòng nhập câu hỏi.";
} elseif (mb_strlen($question, "UTF-8") < 5) {
    $errors["q"] = "Câu hỏi phải có ít nhất 5 ký tự.";
}

// Kiểm tra các đáp án
$options = [
    "a" => $a,
    "b" => $b,
    "c" => $c,
    "d" => $d
];

foreach ($options as $key => $value) {
    if ($value === "") {
        $errors[$key] = "Vui lòng nhập đáp án.";
    }
}

// Kiểm tra đáp án đúng
if (!in_array($answer, ["A", "B", "C", "D"], true)) {
    $errors["ans"] = "Vui lòng chọn đáp án đúng.";
}

// Trả lỗi nếu dữ liệu không hợp lệ
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "errors" => $errors
    ]);
    exit;
}

// Trả dữ liệu đã chuẩn hóa
echo json_encode([
    "success" => true,
    "data" => [
        "topic" => $topic,
        "q" => $question,
        "a" => $a,
        "b" => $b,
        "c" => $c,
        "d" => $d,
        "ans" => $answer
    ]
], JSON_UNESCAPED_UNICODE);
?>