<?php

/**
 * Pengaturan lokasi template Blade dan direktori cache hasil kompilasinya.
 */

return ['paths'=>[resource_path('views')],'compiled'=>env('VIEW_COMPILED_PATH',realpath(storage_path('framework/views'))?:storage_path('framework/views'))];
