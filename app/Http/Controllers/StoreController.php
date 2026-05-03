<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreController extends Controller
{
    private $products = [
        [
            "id" => 1,
            "nama" => "Keripik Kentang",
            "kategori" => "Makanan"
        ],
        [
            "id" => 2,
            "nama" => "Mie Instan",
            "kategori" => "Makanan"
        ],
        [
            "id" => 3,
            "nama" => "Air Mineral",
            "kategori" => "Minuman"
        ],
        [
            "id" => 4,
            "nama" => "Susu Kotak",
            "kategori" => "Minuman"
        ]
    ];

    public function addProduct(Request $request) {
        try {
            $validated = $request->validate([
                'id' => 'required|integer',
                'nama' => 'required|string|min:3|max:50',
                'kategori' => 'required|string|min:3|max:25'
            ]);
        } catch (\Illuminate\Validation\ValidationException $th) {
            return response()->json([
                "message" => "Validasi gagal",
                "errors" => $th->validator->errors()
            ], 422);
        }

        return response()->json([
            "message" => "Produk berhasil ditambahkan",
            "data" => $validated
        ], 201);
    }

    public function list() {
        return response()->json([
            "message" => "Produk berhasil dicari",
            "data" => $this->products
        ], 200);
    }

    public function listById($id) {
        $id = (int) $id;

        foreach ($this->products as $product) {
            if ($product['id'] === $id) {
                return response()->json([
                    "message" => "Produk berhasil dicari",
                    "data" => $product ],
                200);
            }
        }

        return response()->json([
            "message" => "Produk dengan ID {$id} tidak ditemukan"
        ], 404);
    }

    public function updateProduct(Request $request, $id) {
        try {
            $validated = $request->validate([
                'nama' => 'sometimes|required|string|min:3|max:50',
                'kategori' => 'sometimes|required|string|min:3|max:25'
            ]);
        } catch (\Illuminate\Validation\ValidationException $th) {
            return response()->json([
                "message" => "Validasi gagal",
                "errors" => $th->validator->errors()
            ], 422);
        }

        return response()->json([
            "message" => "Produk dengan ID {$id} berhasil diupdate",
            "data" => array_merge(['id' => $id], $validated)
        ]);
    }

    public function deleteProduct($id) {
        return response()->json([
            "message" => "Produk dengan ID {$id} berhasil dihapus"
        ]);
    }
}