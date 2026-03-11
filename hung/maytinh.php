<?php
$result = "";
$expression = "";

if(isset($_POST['expression'])){
    $expression = $_POST['expression'];

    if(preg_match('/^[0-9+\-*\/.() ]+$/', $expression)){
        try{
            eval('$result = '.$expression.';');
        }catch(Throwable $e){
            $result = "Error";
        }
    }else{
        $result = "Invalid";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Calculator</title>

<style>

body{
    background:#e5e5e5;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.calculator{
    background:#f5f5f5;
    padding:20px;
    border-radius:15px;
    width:260px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.display{
    width:100%;
    height:50px;
    background:#222;
    color:white;
    border:none;
    border-radius:8px;
    text-align:right;
    padding-right:10px;
    font-size:20px;
    margin-bottom:15px;
}

.buttons{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
}

button{
    height:45px;
    border:none;
    border-radius:8px;
    font-size:16px;
    background:#ddd;
    cursor:pointer;
}

button:hover{
    background:#ccc;
}

.operator{
    background:#eee;
}

.equal{
    grid-column: span 3;
    background:#9c7a5a;
    color:white;
}

.equal:hover{
    background:#876549;
}

</style>

<script>

function addValue(val){
    document.getElementById("expression").value += val;
}

function clearDisplay(){
    document.getElementById("expression").value="";
}

function del(){
    let input = document.getElementById("expression");
    input.value = input.value.slice(0,-1);
}

</script>

</head>

<body>

<div class="calculator">

<form method="POST">

<input class="display" id="expression" name="expression"
value="<?php echo $expression; ?>" readonly>

<div class="buttons">

<button type="button" onclick="clearDisplay()">C</button>
<button type="button" onclick="del()">DEL</button>
<button type="button" onclick="addValue('.')">.</button>
<button type="button" onclick="addValue('/')">÷</button>

<button type="button" onclick="addValue('7')">7</button>
<button type="button" onclick="addValue('8')">8</button>
<button type="button" onclick="addValue('9')">9</button>
<button type="button" onclick="addValue('*')">×</button>

<button type="button" onclick="addValue('4')">4</button>
<button type="button" onclick="addValue('5')">5</button>
<button type="button" onclick="addValue('6')">6</button>
<button type="button" onclick="addValue('-')">−</button>

<button type="button" onclick="addValue('1')">1</button>
<button type="button" onclick="addValue('2')">2</button>
<button type="button" onclick="addValue('3')">3</button>
<button type="button" onclick="addValue('+')">+</button>

<button type="button" onclick="addValue('0')">0</button>

<button class="equal" type="submit">=</button>

</div>

</form>

<?php
if($result !== ""){
    echo "<h3>Kết quả: $result</h3>";
}
?>

</div>

</body>
</html>