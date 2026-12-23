
<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Phương thức không hợp lệ."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data) || !isset($data["questions"]) || !is_array($data["questions"])) {
    echo json_encode([
        "success" => false,
        "message" => "Dữ liệu câu hỏi không hợp lệ."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$questions = $data["questions"];

foreach ($questions as $q) {
    if (
        !isset($q["id"], $q["topic"], $q["q"],
               $q["a"], $q["b"], $q["c"], $q["d"], $q["ans"])
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Thiếu thông tin câu hỏi."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (
        !is_numeric($q["id"]) ||
        !is_string($q["topic"]) ||
        !is_string($q["q"]) ||
        !is_string($q["a"]) ||
        !is_string($q["b"]) ||
        !is_string($q["c"]) ||
        !is_string($q["d"]) ||
        !in_array(strtoupper($q["ans"]), ["A", "B", "C", "D"])
    ) {
        echo json_encode([
            "success" => false,
            "message" => "Thông tin câu hỏi không hợp lệ."
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$file = __DIR__ . "/question_bank.json";

$result = file_put_contents(
    $file,
    json_encode($questions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

if ($result === false) {
    echo json_encode([
        "success" => false,
        "message" => "Không thể ghi dữ liệu vào máy chủ."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    "success" => true,
    "message" => "Đồng bộ câu hỏi thành công."
], JSON_UNESCAPED_UNICODE);
