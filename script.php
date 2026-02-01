<?php

use App\Models\Product;


$tmp = json_decode(file_get_contents("/home/nipe/SimaKey/temp.txt"), true);

Product::insert($tmp);


















// $tmp = json_decode(file_get_contents("/home/nipe/SimaKey/temp.txt"), true);
// // for ($i = 0; $i < 5; $i++){
// //     echo $tmp[$i] . "\n";
// // }
// echo var_dump($tmp);

// file_put_contents("/home/nipe/SimaKey/temp.txt", json_encode([
//     [
//         "id"=> "41412db7-f7c1-11ef-9132-d85ed3fce028",
//         "group_id"=> "2dffc2c5-d7b7-11ef-912b-d85ed3fce028",
//         "kind_id"=> "9203a96e-cfa4-11ef-912a-d85ed3fce028",
//         "code"=> "00-00004677",
//         "article"=> "100Е1зажиманглО",
//         "name"=> " Зажим для станка 100E1 Wenxing, англия (пара)",
//         "full_name"=> "Зажим для станка 100E1 Wenxing, англия (пара) ",
//         "unit"=> "5шт",
//         "vat_rate"=> "5%"
//     ],
//     [
//         "id"=> "41412db8-f7c1-11ef-9132-d85ed3fce028",
//         "group_id"=> "1da073bd-d4c5-11ef-912b-d85ed3fce028",
//         "kind_id"=> "9203a96e-cfa4-11ef-912a-d85ed3fce028",
//         "code"=> "00-00004678",
//         "article"=> "сзк2уст2",
//         "name"=> " Устройство проверки ровности заточки \"КБ-Mtx\"",
//         "full_name"=> " Устройство проверки ровности заточки \"КБ-Mtx\"",
//         "unit"=> "шт",
//         "vat_rate"=> "5%"
//     ],
//     [
//         "id"=> "41412db9-f7c1-11ef-9132-d85ed3fce028",
//         "group_id"=> "1da073bd-d4c5-11ef-912b-d85ed3fce028",
//         "kind_id"=> "9203a96e-cfa4-11ef-912a-d85ed3fce028",
//         "code"=> "00-00004679",
//         "article"=> "сзк2уст1",
//         "name"=> " Устройство проверки ровности заточки \"КБ-БМ-1\" для станка \"СЗК-2 ",
//         "full_name"=> "Устройство проверки ровности заточки \"КБ-БМ-1\" для станка \"СЗК-2",
//         "unit"=> "шт",
//         "vat_rate"=> "5%"
//     ],
//     [
//         "id"=> "41412dc6-f7c1-11ef-9132-d85ed3fce028",
//         "group_id"=> "",
//         "kind_id"=> "9203a96e-cfa4-11ef-912a-d85ed3fce028",
//         "code"=> "00-00004692",
//         "article"=> "об19090***",
//         "name"=> ",",
//         "full_name"=> ",",
//         "unit"=> "шт",
//         "vat_rate"=> "5%"
//     ],
// ]));