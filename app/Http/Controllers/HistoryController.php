<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user'); // Eager load relasi user

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                // Mencari di tabel transactions berdasarkan invoice_number
                $q->where('invoice_number', 'like', '%' . $search . '%')
                    // Mencari di tabel users (yang sudah di-join) berdasarkan nama kasir
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $transactions = $query->latest()->get();

        return view('history', compact('transactions'));
    }

    public function show($id)
    {
        try {
            $transaction = Transaction::with(['user', 'products'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'cashier_name' => $transaction->user->name ?? 'N/A',
                    'date' => $transaction->created_at->format('d/m/Y H:i:s'),
                    'payment_method' => ucfirst($transaction->payment_method),
                    'total_amount' => $transaction->total_amount,
                    'total_amount_formatted' => 'Rp ' . number_format($transaction->total_amount, 0, ',', '.'),
                    'products' => $transaction->products->map(function ($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'category' => $product->category ?? 'Tidak ada kategori',
                            'quantity' => $product->pivot->quantity,
                            'price_per_item' => $product->pivot->price_per_item,
                            'price_per_item_formatted' => 'Rp ' . number_format($product->pivot->price_per_item, 0, ',', '.'),
                            'subtotal' => $product->pivot->quantity * $product->pivot->price_per_item,
                            'subtotal_formatted' => 'Rp ' . number_format($product->pivot->quantity * $product->pivot->price_per_item, 0, ',', '.'),
                        ];
                    }),
                    'total_items' => $transaction->products->sum('pivot.quantity')
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $transaction = Transaction::findOrFail($id);
            
            // Hapus relasi many-to-many dengan products jika ada
            $transaction->products()->detach();
            
            // Hapus transaksi
            $transaction->delete();
            
            return redirect()->route('history.index')
                ->with('success', 'Transaksi berhasil dihapus.');
                
        } catch (\Exception $e) {
            return redirect()->route('history.index')
                ->with('error', 'Gagal menghapus transaksi. ' . $e->getMessage());
        }
    }
}