
<?php
$fruits = [
    ["name"=>"Apple","desc"=>"Red","fact"=>"Apples are rich in fiber and Vitamin C and are good for digestion.","img"=>"Fruit1.jpg"],
    ["name"=>"Banana","desc"=>"Yellow","fact"=>"Bananas are a healthful addition to a balanced diet and provide vital nutrients.","img"=>"Fruit3.jpg"],
    ["name"=>"Cherry","desc"=>"Red","fact"=>"Cherries contain antioxidants that help reduce inflammation.","img"=>"Fruit5.jpg"],
    ["name"=>"Grapes","desc"=>"Purple/Green","fact"=>"Grapes are used to make wine and contain antioxidants.","img"=>"Fruit8.jpg"],
    ["name"=>"Mango","desc"=>"Orange","fact"=>"Mango is known as the king of fruits and is very sweet.","img"=>"Mango.jpg"],
    ["name"=>"Orange","desc"=>"Orange","fact"=>"Oranges are high in Vitamin C and boost immunity.","img"=>"Orange.jpg"],

    ["name"=>"Avocado","desc"=>"Green","fact"=>"Avocado is rich in healthy fats.","img"=>"Fruit2.jpg"],
    ["name"=>"Blueberry","desc"=>"Blue","fact"=>"Blueberries improve brain function.","img"=>"Fruit4.jpg"],
    ["name"=>"Coconut","desc"=>"Brown","fact"=>"Coconut provides hydration and electrolytes.","img"=>"Fruit6.jpg"],
    ["name"=>"Dragonfruit","desc"=>"Pink","fact"=>"Dragonfruit is rich in antioxidants.","img"=>"Fruit7.jpg"],
    ["name"=>"Kiwi","desc"=>"Green","fact"=>"Kiwi contains high Vitamin C.","img"=>"download.jpg"],
    ["name"=>"Lemon","desc"=>"Yellow","fact"=>"Lemon boosts immunity and detoxifies.","img"=>"Lemon.jpg"],
];

usort($fruits, function($a, $b) {
    return strcmp($a['name'], $b['name']);
});
?>

<!DOCTYPE html>
<html>
<head>
<title>My Fruits</title>

<style>
body {
    background-color: green; 
    font-family: Arial;
}

table {
    width: 90%;
    margin: auto;
    border: 3px solid white;
    background-color: #dcdcdc;
    border-collapse: collapse;
}

th, td {
    border: 2px solid black;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #c0c0c0;
}

h2 {
    text-align: center;
    color: white;
}
img {
    width: 150px;
    height: 100px;
}
</style>
</head>

<body>

<h2>My Fruits</h2>

<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Description</th>
    <th>Facts</th>
</tr>

<?php foreach($fruits as $fruit): ?>
<tr>
    <td><img src="<?php echo $fruit['img']; ?>"></td>
    <td><?php echo $fruit['name']; ?></td>
    <td><?php echo $fruit['desc']; ?></td>
    <td><?php echo $fruit['fact']; ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
