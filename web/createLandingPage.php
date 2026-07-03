<?php

include_once 'config.php';

// Lấy dữ liệu từ yêu cầu POST
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra xem yêu cầu POST có dữ liệu hợp lệ hay không
if (!empty($data['sub_service']) && (!empty($data['hash']) && getBearerToken() == base64_encode($data['hash']))) {
    $subService = $data['sub_service'];

    // Tạo thư mục tương ứng với sub_service nếu chưa tồn tại
    $folderPathPhp = $templateFolderPathPhp . $subService;

    if (!file_exists($folderPathPhp)) {
        mkdir($folderPathPhp, 0777, true);
    } else {
        rename($folderPathPhp, $folderPathPhp.time());
        mkdir($folderPathPhp, 0777, true);
    }

    $folderPathCss =  $templateFolderPathCss . $subService;
    if (!file_exists($folderPathCss)) {
        mkdir($folderPathCss, 0777, true);
    } else {
        rename($folderPathCss, $folderPathCss.time());
        mkdir($folderPathCss, 0777, true);
    }

    // Kiểm tra và lưu trữ các giá trị base64 vào các biến tương ứng
    $cssContent = !empty($data['css']) ? base64_decode($data['css']) : null;
    $landingSuccessContent = !empty($data['landingSuccess']) ? base64_decode($data['landingSuccess']) : null;
    $landingVaaaOtpSuccessContent = !empty($data['landingVaaaOtpSuccess']) ? base64_decode($data['landingVaaaOtpSuccess']) : null;
    $landingVaaaSuccessContent = !empty($data['landingVaaaSuccess']) ? base64_decode($data['landingVaaaSuccess']) : null;
    $vAcceptSuccessContent = !empty($data['v_acceptSuccess']) ? base64_decode($data['v_acceptSuccess']) : null;

    // Lưu trữ các đường dẫn file cần sao chép
    // $phpFilesToCopy = [
    //     'landingSuccess.php' => $landingSuccessContent,
    //     'landingVaaaOtpSuccess.php' => $landingVaaaOtpSuccessContent,
    //     'landingVaaaSuccess.php' => $landingVaaaSuccessContent,
    //     'v_acceptSuccess.php' => $vAcceptSuccessContent
    // ];

    $phpFilesToCopy = [
        'desktopSuccess.php' => $landingSuccessContent,
        'otpDesktopSuccess.php' => $landingVaaaOtpSuccessContent,
        'vaaadesktopSuccess.php' => $landingVaaaSuccessContent,
        'v_acceptdesktopSuccess.php' => $vAcceptSuccessContent
    ];

    // Copy và ghi nội dung vào các file PHP
    foreach ($phpFilesToCopy as $file => $content) {
        $destinationFile = $folderPathPhp . '/' . $file;

        if ($content !== null) {
            file_put_contents($destinationFile, $content);
        } else {
            $sourceFile = $templateFolderPathPhp . '/' . $file;
            copy($sourceFile, $destinationFile);
        }
    }

    // Copy file CSS
    $cssFileToCopy = 'default_vaaa.css';
    $destinationFile = $folderPathCss . '/' . $cssFileToCopy;

    if ($cssContent !== null) {
        file_put_contents($destinationFile, $cssContent);
    } else {
        $sourceFile = $templateFolderPathCss . '/' . $cssFileToCopy;
        copy($sourceFile, $destinationFile);
    }

    // Phản hồi thành công nếu thư mục và file được sao chép thành công
    $response = [
        'code' => 200,
        'status' => 'success',
        'message' => 'Folder created and files copied successfully.'
    ];
} else {
    // Phản hồi lỗi nếu không có trường sub_service trong yêu cầu POST
    $response = [
        'code' => 500,
        'status' => 'error',
        'message' => 'Invalid request data.'
    ];
}

// Trả về phản hồi dưới dạng JSON
header('Content-Type: application/json');
echo json_encode($response);
