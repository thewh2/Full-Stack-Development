<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php

        //Exercise 1
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        // echo implode(", ", $categories);

        // foreach ($categories as $value){
        //     echo $value . "<br>";
        // }

        //Exercise 2
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        //Exercise 3

        // echo $product["name"];

        // foreach ($product as $productKey=> $productValue){
        //     echo $productKey . " : " . "$productValue". "<br>";
        //     echo "{$productKey} : $productValue <br>";
        // }


        // Exercise 4
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25]
            // Add at least three more products
        ];

        // print_r($products[0]["name"])

        // Exercise 4 : Using foreach loop
//         foreach ($products as $value) {

//         echo "id: {$value["id"]}<br>";
//         echo "name: {$value["name"]} <br>";
//         echo "category: {$value["category"]} <br>";+
//         echo "price: {$value["price"]} <br>";
//         echo "stock: {$value["stock"]} <br>";

//         echo "<br>";

// }

        // Exercise 5 : array_filter()
        // $filteredProduct = array_filter($products, fn($value) => $value["price"]>500);
        // print_r($filteredProduct);

        // function square($num){
        //     return $num*$num;
        // }

        // square(5);

        // $sqr = fn($num) => $num*$num;
        // $sqr(6);

        // Exercise 6 : array_filter()
        // $filteredStock = array_filter($products, fn($value) => $value["stock"] < 10);
        // print_r($filteredStock);



        //Exercise 7 : array_map()
        // $mappedProduct = array_map(fn($value)=>$value["name"] , $products);
        // print_r($mappedProduct);

        // Exercise 8 : array_map()
        // $displayProducts = array_map(fn($value) => $value["name"] . " - Rs. " . $value["price"], $products);
        // print_r($displayProducts);

        // Exercise 9 : array_reduce()
        // $totalValue = array_reduce($products, fn($total, $value) => $total + ($value["price"] * $value["stock"]), 0);
        // echo "Total Stock Value: Rs. " . $totalValue . "<br>";


        // Exercise 10 : array_reduce()
        // $totalProducts = array_reduce($products, fn($count, $value) => $count + ($value["stock"] > 0 ? 1 : 0), 0);
        // echo "Products in Stock: " . $totalProducts . "<br>";

        // Exercise 11 : array_reverse()
        // $reversedProducts = array_reverse($products);
        // print_r($reversedProducts);


        // Exercise 12 : formatPrice()
        function formatPrice($price) {
            return "Rs. " . $price;
        }

        echo formatPrice(850);





    ?>
</body>
</html>
