<?php



// Chiedo scusa all'insegnante, non ho letto correttamente la traccia, direi vada bene, grazie!!!



class Company {
    public $name;
    public $location;
    public $tot_employees;

    public static $avg_salary = 1500;   
    public static $total = 0;         

    public function __construct($name, $location, $tot_employees = 0) {
        $this->name = $name;
        $this->location = $location;
        $this->tot_employees = $tot_employees;
    }

    public function printEmployees() {
        if ($this->tot_employees > 0) {
            echo "L'ufficio {$this->name} con sede in {$this->location} ha ben {$this->tot_employees} dipendenti.\n";
        } else {
            echo "L'ufficio {$this->name} con sede in {$this->location} non ha dipendenti.\n";
        }
    }

    public function calculateAnnualCost($months = 12) {
        return $this->tot_employees * self::$avg_salary * $months;
    }

    public function printAnnualCost() {
        echo "La spesa annuale di {$this->name} è di {$this->calculateAnnualCost()} euro.\n";
    }

    public function addToTotal() {
        self::$total += $this->calculateAnnualCost();
    }

    public static function printTotal() {
        echo "La spesa totale di tutte le aziende è di " . self::$total . " euro.\n";
    }
}

$companies = [
    new Company('Aulab', 'Italia', 50),
    new Company('Sony', 'Giappone', 21),
    new Company('Google', 'USA', 100),
    new Company('SAP', 'Germania', 30),
    new Company('Nokia', 'Finlandia'),  
];
foreach ($companies as $company) {
    $company->printEmployees();
    $company->printAnnualCost();
    $company->addToTotal();
}

Company::printTotal();