<?php
header("Content-Type: application/json; charset=UTF-8");

// Nhận dữ liệu từ JavaScript
$json = file_get_contents("php://input");
$data = json_decode($json, true);

// Kiểm tra dữ liệu gửi lên
if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "errors" => [
            "form" => "Dữ liệu gửi lên không hợp lệ."
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Lấy và chuẩn hóa dữ liệu
function chuanHoa($value) {
    if (!is_string($value)) {
        return "";
    }

    $value = trim($value);
    $value = preg_replace('/\s+/u', ' ', $value);

    return $value;
}

$topic = chuanHoa($data["topic"] ?? "");
$q = chuanHoa($data["q"] ?? "");
$a = chuanHoa($data["a"] ?? "");
$b = chuanHoa($data["b"] ?? "");
$c = chuanHoa($data["c"] ?? "");
$d = chuanHoa($data["d"] ?? "");
$ans = chuanHoa($data["ans"] ?? "");

$loi = [];

// Danh sách chủ đề hợp lệ
$chuDeHopLe = [
    "Lập trình Web",
    "Cơ sở dữ liệu",
    "Mạng máy tính",
    "Cấu trúc dữ liệu"
];

// Kiểm tra chủ đề
if (!in_array($topic, $chuDeHopLe, true)) {
    $loi["topic"] = "Vui lòng chọn chủ đề hợp lệ.";
}

// Kiểm tra câu hỏi
if ($q == "") {
    $loi["q"] = "Vui lòng nhập câu hỏi.";
} else if (mb_strlen($q, "UTF-8") < 5 ||
           mb_strlen($q, "UTF-8") > 500) {
    $loi["q"] = "Câu hỏi phải từ 5 đến 500 ký tự.";
}

// Kiểm tra các đáp án
$dsDapAn = [
    "a" => $a,
    "b" => $b,
    "c" => $c,
    "d" => $d
];

foreach ($dsDapAn as $ten => $giatri) {
    if ($giatri == "") {
        $loi[$ten] = "Vui lòng nhập đáp án.";
    } else if (mb_strlen($giatri, "UTF-8") > 200) {
        $loi[$ten] = "Đáp án không được quá 200 ký tự.";
    }
}

// Kiểm tra đáp án đúng
if (!in_array($ans, ["A", "B", "C", "D"], true)) {
    $loi["ans"] = "Vui lòng chọn đáp án đúng.";
}

// Trả kết quả về JavaScript
if (!empty($loi)) {
    echo json_encode([
        "success" => false,
        "errors" => $loi,
        "data" => [
            "topic" => $topic,
            "q" => $q,
            "a" => $a,
            "b" => $b,
            "c" => $c,
            "d" => $d,
            "ans" => $ans
        ]
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "success" => true,
        "message" => "Dữ liệu hợp lệ!",
        "data" => [
            "topic" => $topic,
            "q" => $q,
            "a" => $a,
            "b" => $b,
            "c" => $c,
            "d" => $d,
            "ans" => $ans
        ]
    ], JSON_UNESCAPED_UNICODE);
}
?>