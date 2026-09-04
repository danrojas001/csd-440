<!--
Dan Rojas
Mod 6.2
31-Aug-26
-->

<!-- A program that contains a class which takes a number on instantiation and can retrieve it, change it, and test if it is even, odd, or prime.  -->

<?php
$title = "Dan's MyInteger page";

class RojasMyInteger
{
    // Single int as property
    private int $number;

    // Constructor
    function __construct(int $number)
    {
        $this->number = $number;
    }

    // Getter
    function getNumber(): int
    {
        return $this->number;
    }

    // Setter
    function setNumber(int $number): void
    {
        $this->number = $number;
    }

    // Tests if $number is even
    function isEven(): bool
    {
        if ($this->number % 2 == 0) {
            echo "{$this->number} is even.";
            return true;
        }
        echo "{$this->number} is not even.";
        return false;
    }

    // Tests if $number is odd
    function isOdd()
    {
        if ($this->number % 2 !== 0) {
            echo "{$this->number} is odd.";
            return true;
        }
        echo "{$this->number} is not odd.";
        return false;
    }

    // Tests if $number is prime
    function isPrime(): bool
    {
        if ($this->number < 2) {
            echo "{$this->number} is not prime.";
            return false;
        } else {
            for ($i = 2; $i < $this->number; $i++) {
                if ($this->number % $i == 0) {
                    echo "{$this->number} is not prime.";
                    return false;
                }
            }
        }
        echo "{$this->number} is prime.";
        return true;
    }
}

// Instantiate 2 RojasMyInteger objects
$test1 = new RojasMyInteger(7);
$test2 = new RojasMyInteger(8);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
</head>

<body>
    <header>
        <h1><?= $title ?></h1>
    </header>
    <main>
        <!-- Running and displaying output from methods for Test1 object -->
        <div>
            <p>$test1 has an initial value of <?php echo $test1->getNumber() ?>.</p>
            <p>I'll now use my setter to set a different value.</p>
            <?php $test1->setNumber(5) ?>
            <p>It's now set to <?php echo $test1->getNumber() ?>.</p>
            <p>Now I'll check if $test1 is a even, odd, or prime.
            <p><?php $test1->isEven(); ?></p>
            <p><?php $test1->isOdd(); ?></p>
            <p><?php $test1->isPrime(); ?></p>
        </div>
        <br>
        <!-- Running and displaying output from methods for Test2 object -->
        <div>
            <p>$test2 has an initial value of <?php echo $test2->getNumber() ?>.</p>
            <p>I'll now use my setter to set a different value.</p>
            <?php $test2->setNumber(12) ?>
            <p>It's now set to <?php echo $test2->getNumber() ?>.</p>
            <p>Now I'll check if $test2 is a even, odd, or prime.
            <p><?php $test2->isEven(); ?></p>
            <p><?php $test2->isOdd(); ?></p>
            <p><?php $test2->isPrime(); ?></p>
        </div>
    </main>
</body>

</html>