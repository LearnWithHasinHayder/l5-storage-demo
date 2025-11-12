<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocalStorageController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\PrivateStorageController;
use App\Http\Controllers\S3StorageController;
use App\Http\Controllers\R2StorageController;
use App\Http\Controllers\FileManagerController;

// Home page
Route::get('/', function () {
    return view('storage.index');
})->name('storage.index');

// Local Storage Routes
Route::prefix('local')->group(function () {
    Route::get('/', [LocalStorageController::class, 'index'])->name('local.index');
    Route::post('/upload', [LocalStorageController::class, 'upload'])->name('local.upload');
    Route::post('/create-directory', [LocalStorageController::class, 'createDirectory'])->name('local.create-directory');
    Route::post('/prepend', [LocalStorageController::class, 'prepend'])->name('local.prepend');
    Route::post('/append', [LocalStorageController::class, 'append'])->name('local.append');
    Route::get('/view/{path}', [LocalStorageController::class, 'view'])->name('local.view');
    Route::post('/delete', [LocalStorageController::class, 'delete'])->name('local.delete');
    Route::post('/delete-directory', [LocalStorageController::class, 'deleteDirectory'])->name('local.delete-directory');
});

// Public Storage Routes
Route::prefix('public')->group(function () {
    Route::get('/', [PublicStorageController::class, 'index'])->name('public.index');
    Route::post('/upload', [PublicStorageController::class, 'upload'])->name('public.upload');
    Route::get('/download/{path}', [PublicStorageController::class, 'download'])->name('public.download');
    Route::post('/delete', [PublicStorageController::class, 'delete'])->name('public.delete');
});

// Private Storage Routes
Route::prefix('private')->group(function () {
    Route::get('/', [PrivateStorageController::class, 'index'])->name('private.index');
    Route::post('/upload', [PrivateStorageController::class, 'upload'])->name('private.upload');
    Route::post('/temporary-url', [PrivateStorageController::class, 'temporaryUrl'])->name('private.temporary-url');
    Route::get('/download/{path}', [PrivateStorageController::class, 'download'])->name('private.download');
    Route::post('/delete', [PrivateStorageController::class, 'delete'])->name('private.delete');
});

// S3 Storage Routes
Route::prefix('s3')->group(function () {
    Route::get('/', [S3StorageController::class, 'index'])->name('s3.index');
    Route::post('/upload', [S3StorageController::class, 'upload'])->name('s3.upload');
    Route::post('/temporary-url', [S3StorageController::class, 'temporaryUrl'])->name('s3.temporary-url');
    Route::post('/permanent-url', [S3StorageController::class, 'permanentUrl'])->name('s3.permanent-url');
    Route::post('/change-visibility', [S3StorageController::class, 'changeVisibility'])->name('s3.change-visibility');
    Route::post('/delete', [S3StorageController::class, 'delete'])->name('s3.delete');
});
// R2 Storage Routes
Route::prefix('r2')->group(function () {
    Route::get('/', [R2StorageController::class, 'index'])->name('r2.index');
    Route::post('/upload', [R2StorageController::class, 'upload'])->name('r2.upload');
    Route::post('/temporary-url', [R2StorageController::class, 'temporaryUrl'])->name('r2.temporary-url');
    Route::post('/permanent-url', [R2StorageController::class, 'permanentUrl'])->name('r2.permanent-url');
    Route::post('/change-visibility', [R2StorageController::class, 'changeVisibility'])->name('r2.change-visibility');
    Route::post('/delete', [R2StorageController::class, 'delete'])->name('r2.delete');
});

// Simple File Manager Routes - Beginner Friendly
Route::prefix('filemanager')->group(function () {
    Route::get('/', [FileManagerController::class, 'index'])->name('filemanager.index');
    Route::post('/upload', [FileManagerController::class, 'upload'])->name('filemanager.upload');
    Route::post('/create-folder', [FileManagerController::class, 'createFolder'])->name('filemanager.create-folder');
    Route::get('/view/{path}', [FileManagerController::class, 'viewFile'])->name('filemanager.view');
    Route::post('/delete-file', [FileManagerController::class, 'deleteFile'])->name('filemanager.delete-file');
    Route::post('/delete-folder', [FileManagerController::class, 'deleteFolder'])->name('filemanager.delete-folder');
});
