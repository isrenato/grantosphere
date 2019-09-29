<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class Helpers
{
    public static function getImageCache($path = '', $width = 50, $height = 50, $folder = null): string
    {
        if (!File::exists(public_path() . $path)
            || !is_file(public_path() . $path)
        ) {
            $path = '/assets/images/noimage.png';
        }
        $ext = explode('.', $path);
        if (end($ext) == 'svg') {
            return $path;
        }
        $name = md5($path . $width . $height) . '.' . end($ext);
        if (!File::exists(public_path() . '/assets/images/cache')) {
            File::makeDirectory(public_path() . '/assets/images/cache', 0777);
        }
        if ($folder != null
            && !File::exists(public_path() . '/assets/images/cache/' . $folder)
        ) {
            File::makeDirectory(public_path() . '/assets/images/cache/'
                . $folder, 0777);
        }
        $filename = public_path() . '/assets/images/cache/' . ($folder != null
                ? $folder . '/' : '') . $name;
        if (!File::exists($filename)) {
            Image::make(public_path() . '/' . $path)->fit($width, $height)
                ->save($filename);
        }
        return asset('/assets/images/cache/' . ($folder != null ? $folder . '/' : '') . $name);
    }

}
