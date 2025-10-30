<?php
declare(strict_types=1);


interface LeadInterface {
    public function lead(): string; 
}

interface ApplicationCreatorInterface {
    public function createApplication(): string; 
}

interface WebinarSpeakerInterface {
    public function speakAtWebinar(): string;
}

abstract class Employee {
    protected string $firstName;
    protected string $lastName;
    private float $baseSalary;
    public string $position;

    public function __construct(string $firstName, string $lastName, float $baseSalary, string $position) {
        $this->firstName  = $firstName;
        $this->lastName   = $lastName;
        $this->baseSalary = $baseSalary;
        $this->position   = $position;
    }


    public function getFullName(): string {
        return "{$this->lastName} {$this->firstName}";
    }

    public function getBaseSalary(): float {
        return $this->baseSalary;
    }

    public function getSalary(): float {
        return $this->baseSalary;
    }


    public function getInfo(): string {
        return $this->getFullName() . ", позиция: {$this->position}, зарплата: " . $this->formatMoney($this->getSalary());
    }


    protected function formatMoney(float $amount): string {
        return number_format($amount, 0, ',', ' ') . " попугаев";
    }

    abstract public function describeRole(): string;
}

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface {
    private int $teamSize;
    private string $department;
    private float $bonusPercent; 

    public function __construct(
        string $firstName,
        string $lastName,
        float $baseSalary,
        string $department,
        int $teamSize,
        float $bonusPercent = 0.2
    ) {
        parent::__construct($firstName, $lastName, $baseSalary, "директор");
        $this->department   = $department;
        $this->teamSize     = $teamSize;
        $this->bonusPercent = $bonusPercent;
    }


    public function lead(): string {
        return "руководит отделом {$this->department}, команда: {$this->teamSize} человек";
    }

    public function approveBudget(): string {
        return "утверждает бюджеты и стратегию развития";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по лидерству и архитектуре систем";
    }

    public function getSalary(): float {
        return $this->getBaseSalary() * (1 + $this->bonusPercent);
    }

    public function describeRole(): string {
        return "{$this->lead()}, {$this->approveBudget()}, {$this->speakAtWebinar()}";
    }
}

class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface {
    private array $projects;       
    private int $reportsCount;    
    private float $kpiBonus;       

    public function __construct(
        string $firstName,
        string $lastName,
        float $baseSalary,
        array $projects,
        int $reportsCount,
        float $kpiBonus = 1000
    ) {
        parent::__construct($firstName, $lastName, $baseSalary, "менеджер");
        $this->projects    = $projects;
        $this->reportsCount= $reportsCount;
        $this->kpiBonus    = $kpiBonus;
    }

    public function lead(): string {
        $p = empty($this->projects) ? "без проектов" : "проекты: " . implode(", ", $this->projects);
        return "координирует {$this->reportsCount} сотрудников, {$p}";
    }

    public function planSprint(): string {
        return "планирует спринты и приоритизирует задачи";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по agile и коммуникациям";
    }

    public function getSalary(): float {
        return $this->getBaseSalary() + $this->kpiBonus;
    }

    public function describeRole(): string {
        return "{$this->lead()}, {$this->planSprint()}, {$this->speakAtWebinar()}";
    }
}


class Programmer extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface {
    private string $language;
    private string $level;    
    private int $bugsFixed;

    public function __construct(
        string $firstName,
        string $lastName,
        float $baseSalary,
        string $language,
        string $level,
        int $bugsFixed = 0
    ) {
        parent::__construct($firstName, $lastName, $baseSalary, "программист");
        $this->language = $language;
        $this->level    = $level;
        $this->bugsFixed= $bugsFixed;
    }

    public function createApplication(): string {
        return "пишет код на {$this->language}, уровень: {$this->level}";
    }

    public function refactor(): string {
        return "рефакторит модули, исправлено багов: {$this->bugsFixed}";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по паттернам и лучшим практикам";
    }

    public function getSalary(): float {
        $mult = match (strtolower($this->level)) {
            'junior' => 1.0,
            'middle' => 1.2,
            'senior' => 1.5,
            default  => 1.0
        };
        return $this->getBaseSalary() * $mult;
    }

    public function describeRole(): string {
        return "{$this->createApplication()}, {$this->refactor()}, {$this->speakAtWebinar()}";
    }
}

class Tester extends Employee implements WebinarSpeakerInterface {
    private array $testTypes;    
    private int $coverage;      
    private bool $canAutomate;   стами

    public function __construct(
        string $firstName,
        string $lastName,
        float $baseSalary,
        array $testTypes,
        int $coverage,
        bool $canAutomate
    ) {
        parent::__construct($firstName, $lastName, $baseSalary, "тестировщик");
        $this->testTypes   = $testTypes;
        $this->coverage    = max(0, min(100, $coverage));
        $this->canAutomate = $canAutomate;
    }

    public function testProduct(): string {
        $types = implode(", ", $this->testTypes);
        return "проводит тестирование: {$types}, покрытие: {$this->coverage}%";
    }

    public function fileBug(): string {
        return "заводит отчёты о дефектах и помогает воспроизводить их";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по качеству и тест-дизайну";
    }

    public function getSalary(): float {
        $bonus = $this->canAutomate ? 500 : 0;
        return $this->getBaseSalary() + $bonus;
    }

    public function describeRole(): string {
        $auto = $this->canAutomate ? "умеет автоматизировать тесты" : "специализируется на ручном тестировании";
        return "{$this->testProduct()}, {$this->fileBug()}, {$auto}, {$this->speakAtWebinar()}";
    }
}

$staff = [
    new Director("Иван", "Иванов", 30000, "R&D", 10, 0.25),
    new Manager("Ольга", "Петрова", 20000, ["CRM", "Мобильное приложение"], 4, 2000),

    new Programmer("Павел", "Сидоров", 15000, "PHP", "Senior", 47),
    new Programmer("Алина", "Кузнецова", 12000, "JavaScript", "Middle", 23),

    new Tester("Виктор", "Романов", 11000, ["ручные", "автотесты"], 78, true),
];

$totalSalary = 0;
foreach ($staff as $person) {
    $totalSalary += $person->getSalary();

    $abilities = [];

    if ($person instanceof ApplicationCreatorInterface) {
        $abilities[] = "может заниматься разработкой приложения: " . $person->createApplication();
    }
    if ($person instanceof WebinarSpeakerInterface) {
        $abilities[] = "может проводить вебинары: " . $person->speakAtWebinar();
    }
    if ($person instanceof LeadInterface) {
        $abilities[] = "может руководить: " . $person->lead();
    }

    echo $person->getFullName()
        . ", позиция: {$person->position}, зарплата: "
        . number_format($person->getSalary(), 0, ',', ' ')
        . " попугаев, "
        . implode("; ", $abilities)
        . ".\n";
}

echo "\nОбщее количество сотрудников: " . count($staff) . ".\n";
echo "Общая сумма зарплат: " . number_format($totalSalary, 0, ',', ' ') . " попугаев.\n";
