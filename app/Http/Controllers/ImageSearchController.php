<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ImageSearchController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'image' => 'required|image'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Tạo thư mục upload nếu chưa có
        |--------------------------------------------------------------------------
        */

        $uploadPath = public_path('uploads/search');

        if (!File::exists($uploadPath)) {

            File::makeDirectory(
                $uploadPath,
                0777,
                true
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Lưu ảnh
        |--------------------------------------------------------------------------
        */

        $filename = time() . "." . $request->file('image')->extension();

        $request->file('image')->move(
            $uploadPath,
            $filename
        );

        $imagePath = $uploadPath . DIRECTORY_SEPARATOR . $filename;

        /*
        |--------------------------------------------------------------------------
        | Gọi Python
        |--------------------------------------------------------------------------
        */

        $python = "python";

        $script = base_path("python/search.py");

        $command =
            "\"{$python}\" " .
            "\"{$script}\" " .
            "\"{$imagePath}\"";

        $result = trim(shell_exec($command));

        /*
        |--------------------------------------------------------------------------
        | Xóa ảnh tạm
        |--------------------------------------------------------------------------
        */

        if (file_exists($imagePath)) {

            unlink($imagePath);

        }

        /*
        |--------------------------------------------------------------------------
        | Không tìm thấy
        |--------------------------------------------------------------------------
        */

        if (empty($result) || $result == "None" || strtolower($result) == "null") {

            return redirect()
                ->route('product')
                ->with('search_fail', true); // Thay đổi ở đây: Không truyền chuỗi text lỗi nữa

        }
        /*
        |--------------------------------------------------------------------------
        | Chuyển sang trang sản phẩm
        |--------------------------------------------------------------------------
        */

        return redirect()->route(
            'product',
            [
                'image_result' => $result
            ]
        );
    }
}