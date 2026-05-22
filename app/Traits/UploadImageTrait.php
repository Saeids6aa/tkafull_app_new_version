<?php

namespace App\Traits;

trait UploadImageTrait
{
    protected function saveImages($photo, $folder)
    {
        if (!$photo) {
            return null; // ما في صورة مرفوعة
        }

        $file_extension = $photo->getClientOriginalExtension();
        $file_name = time() . '.' . $file_extension;
        $path = public_path($folder);

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $photo->move($path, $file_name);

        return $file_name;
    }
}
