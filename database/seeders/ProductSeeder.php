<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'ワイヤレスイヤホン',
                'description' => '高音質Bluetoothイヤホン。最大8時間連続再生、IPX4防水対応。コンパクトな充電ケース付き。',
                'price'       => 3980,
                'stock'       => 15,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'コットンTシャツ',
                'description' => '100%オーガニックコットン使用。柔らかな肌触りで着心地抜群。洗濯機使用可。S/M/L/XL展開。',
                'price'       => 1980,
                'stock'       => 30,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'スマートフォンスタンド',
                'description' => 'アルミ合金製の折りたたみスマートフォンスタンド。縦横両対応、角度調整可能。',
                'price'       => 980,
                'stock'       => 50,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'ステンレスボトル',
                'description' => '500ml真空断熱ステンレスボトル。保冷24時間・保温12時間対応。BPAフリー。',
                'price'       => 2480,
                'stock'       => 20,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'ノートパソコンバッグ',
                'description' => '15.6インチまで対応のスリムなPCバッグ。撥水加工、USB充電ポート付き。',
                'price'       => 4980,
                'stock'       => 8,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'デスクライト',
                'description' => 'LED調光調色デスクライト。5段階の明るさ調整と3色カラー切替。USB充電ポート内蔵。',
                'price'       => 3280,
                'stock'       => 12,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'メカニカルキーボード',
                'description' => '87キーコンパクトメカニカルキーボード。青軸スイッチ、RGBバックライト搭載。',
                'price'       => 8980,
                'stock'       => 5,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'ポータブルスピーカー',
                'description' => 'Bluetoothポータブルスピーカー。360度サウンド、防水IPX7対応、最大12時間再生。',
                'price'       => 5980,
                'stock'       => 10,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'ウォーキングシューズ',
                'description' => 'クッション性に優れた軽量ウォーキングシューズ。通気性メッシュアッパー採用。',
                'price'       => 6800,
                'stock'       => 0,
                'image_path'  => 'products/placeholder.jpg',
            ],
            [
                'name'        => 'マウスパッド XL',
                'description' => '900×400mmのXLサイズマウスパッド。滑り止め加工、防水コーティング済み。',
                'price'       => 1280,
                'stock'       => 25,
                'image_path'  => 'products/placeholder.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
