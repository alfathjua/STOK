<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Dashboard tim lapangan: daftar seluruh stok keluar terbaru.
     */
    public function dashboard(Request $request): View
    {
        $stockOuts = StockOut::with(['detailStock', 'user', 'arrivalPhotographer'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('dash.team.dashboard', compact('stockOuts'));
    }

    /**
     * Simpan foto konfirmasi stok sampai dari tim lapangan.
     * Menerima gambar base64 dari modal kamera browser.
     */
    public function storeArrivalPhoto(Request $request, StockOut $stockOut): JsonResponse
    {
        $request->validate([
            'photo' => ['required', 'string'],
        ]);

        $dataUri = $request->input('photo');

        if (! str_starts_with($dataUri, 'data:image')) {
            return response()->json(['success' => false, 'message' => 'Data gambar tidak valid.'], 422);
        }

        // Jika sudah ada foto sebelumnya, hapus dulu
        if ($stockOut->arrival_photo) {
            Storage::disk('local')->delete($stockOut->arrival_photo);
        }

        $storagePath = $this->compressAndStoreBase64($dataUri, 'arrival');

        /** @var User $user */
        $user = Auth::user();

        $stockOut->update([
            'arrival_photo' => $storagePath,
            'arrival_photo_at' => now(),
            'arrival_photo_by' => $user->id,
        ]);

        ActivityLogger::create('Stok Keluar', json_encode([
            'summary' => 'Memotret konfirmasi stok sampai ke '.$stockOut->company_name,
            'company' => $stockOut->company_name,
            'item_name' => $stockOut->detailStock?->item_name,
            'qty' => $stockOut->qty,
            'price' => (float) $stockOut->price,
            'stock_out_id' => $stockOut->id,
            'arrival_photo' => $storagePath,
        ]));

        return response()->json([
            'success' => true,
            'photo_url' => route('private.file', ['path' => $storagePath]),
            'taken_at' => $stockOut->arrival_photo_at->translatedFormat('d M Y, H:i'),
            'taken_by' => $user->name,
        ]);
    }

    /**
     * Compress a base64-encoded image to <100 KB WebP using PHP GD,
     * then store it on the 'local' disk.
     */
    private function compressAndStoreBase64(string $dataUri, string $directory): string
    {
        $base64Data = substr($dataUri, strpos($dataUri, ',') + 1);
        $binaryData = base64_decode($base64Data, strict: true);

        if ($binaryData === false || strlen($binaryData) < 10) {
            abort(422, 'Data gambar tidak valid.');
        }

        $source = @imagecreatefromstring($binaryData);

        if (! $source) {
            abort(422, 'Gagal memproses gambar. Pastikan data kamera valid.');
        }

        $origW = imagesx($source);
        $origH = imagesy($source);
        $maxSide = 1280;

        if ($origW > $maxSide || $origH > $maxSide) {
            if ($origW >= $origH) {
                $newW = $maxSide;
                $newH = (int) round($origH * ($maxSide / $origW));
            } else {
                $newH = $maxSide;
                $newW = (int) round($origW * ($maxSide / $origH));
            }
            $canvas = imagecreatetruecolor($newW, $newH);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($source);
            $source = $canvas;
        }

        $quality = 80;
        $targetBytes = 100 * 1024;

        do {
            ob_start();
            imagewebp($source, null, $quality);
            $webpData = ob_get_clean();
            $quality -= 5;
        } while (strlen($webpData) > $targetBytes && $quality >= 10);

        imagedestroy($source);

        $filename = Str::uuid().'.webp';
        $storagePath = $directory.'/'.$filename;

        Storage::disk('local')->put($storagePath, $webpData);

        return $storagePath;
    }
}
