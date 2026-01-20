<?php
// 2.Create a BankAccount class demonstrating encapsulation:

// Private Properties:

// accountNumber
// accountHolder
// balance
// pin
// Public Methods:

// Constructor
// deposit($amount) - adds money to balance
// withdraw($amount, $pin) - withdraws money if PIN matches and sufficient balance
// getBalance($pin) - returns balance if PIN matches
// changePin($oldPin, $newPin) - changes PIN if old PIN matches
// Task: Create a bank account and perform multiple transactions (deposits, withdrawals). Display transaction history.

class BankAccount {
    private $accountNumber;
    private $accountHolder;
    private $balance;
    private $pin;

    // Constructor
    public function __construct($accountNumber, $accountHolder, $initialBalance, $pin) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $initialBalance;
        $this->pin = $pin;
    }

    // Deposit method
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Deposited: $$amount. New Balance: $$this->balance<br>";
        } else {
            echo "Deposit amount must be positive.<br>";
        }
    }

    // Withdraw method
    public function withdraw($amount, $pin) {
        if ($pin !== $this->pin) {
            echo "Incorrect PIN. Withdrawal denied.<br>";
            return;
        }
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            echo "Withdrew: $$amount. New Balance: $$this->balance<br>";
        } else {
            echo "Insufficient balance or invalid amount.<br>";
        }
    }

    // Get Balance method
    public function getBalance($pin) {
        if ($pin === $this->pin) {
            return $this->balance;
        } else {
            echo "Incorrect PIN. Cannot retrieve balance.<br>";
            return null;
        }
    }

    // Change PIN method
    public function changePin($oldPin, $newPin) {
        if ($oldPin === $this->pin) {
            $this->pin = $newPin;
            echo "PIN changed successfully.<br>";
        } else {
            echo "Incorrect old PIN. Cannot change PIN.<br>";
        }
    }
}
// Example usage
$account = new BankAccount("123456789", "John Doe", 1000, "1234");
$account->deposit(500); 
$account->withdraw(200, "1234"); 
echo "Current Balance: $" . $account->getBalance("1234") . "<br>";
$account->changePin("1234", "5678");
$account->withdraw(100, "5678"); 
echo "Final Balance: $" . $account->getBalance("5678") . "<br>";

?>