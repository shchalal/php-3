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
    protected float $baseSalary;
    protected string $position;

    public function __construct(string $firstName, string $lastName, float $baseSalary) {
        $this->firstName  = $firstName;
        $this->lastName   = $lastName;
        $this->baseSalary = $baseSalary;
    }

    public function getFullName(): string {
        return "{$this->lastName} {$this->firstName}";
    }

    public function getSalary(): float {
        return $this->baseSalary;
    }

    protected function formatMoney(float $amount): string {
        return number_format($amount, 0, ',', ' ') . " попугаев";
    }

    abstract public function describeRole(): string;

    public function __toString(): string {
        $abilities = [];

        if ($this instanceof ApplicationCreatorInterface) {
            $abilities[] = "разрабатывает приложения";
        }
        if ($this instanceof LeadInterface) {
            $abilities[] = "руководит";
        }
        if ($this instanceof WebinarSpeakerInterface) {
            $abilities[] = "проводит вебинары";
        }

        $abilitiesText = empty($abilities) ? '' : ' (' . implode(', ', $abilities) . ')';

        return sprintf(
            "%s, позиция: %s, зарплата: %s%s.\nОсобенности: %s.\n",
            $this->getFullName(),
            $this->position,
            $this->formatMoney($this->getSalary()),
            $abilitiesText,
            $this->describeRole()
        );
    }
}

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface {
    private string $department;
    private int $teamSize;
    private float $bonusPercent;

    public function __construct(string $firstName, string $lastName, float $baseSalary, string $department, int $teamSize, float $bonusPercent = 0.2) {
        parent::__construct($firstName, $lastName, $baseSalary);
        $this->department   = $department;
        $this->teamSize     = $teamSize;
        $this->bonusPercent = $bonusPercent;
        $this->position     = "директор";
    }

    public function getSalary(): float {
        return $this->baseSalary * (1 + $this->bonusPercent);
    }

    public function lead(): string {
        return "руководит отделом {$this->department} ({$this->teamSize} человек)";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по лидерству и архитектуре систем";
    }

    public function describeRole(): string {
        return "{$this->lead()}, утверждает бюджеты, {$this->speakAtWebinar()}";
    }
}

class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface {
    private array $projects;
    private int $reportsCount;
    private float $kpiBonus;

    public function __construct(string $firstName, string $lastName, float $baseSalary, array $projects, int $reportsCount, float $kpiBonus = 1000) {
        parent::__construct($firstName, $lastName, $baseSalary);
        $this->projects     = $projects;
        $this->reportsCount = $reportsCount;
        $this->kpiBonus     = $kpiBonus;
        $this->position     = "менеджер";
    }

    public function getSalary(): float {
        return $this->baseSalary + $this->kpiBonus;
    }

    public function lead(): string {
        $projects = empty($this->projects) ? "без проектов" : implode(", ", $this->projects);
        return "координирует {$this->reportsCount} сотрудников, проекты: {$projects}";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по agile и коммуникациям";
    }

    public function describeRole(): string {
        return "{$this->lead()}, планирует спринты, {$this->speakAtWebinar()}";
    }
}

class Programmer extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface {
    private string $language;
    private string $level;
    private int $bugsFixed;

    public function __construct(string $firstName, string $lastName, float $baseSalary, string $language, string $level, int $bugsFixed = 0) {
        parent::__construct($firstName, $lastName, $baseSalary);
        $this->language  = $language;
        $this->level     = $level;
        $this->bugsFixed = $bugsFixed;
        $this->position  = "программист";
    }

    public function getSalary(): float {
        $mult = match (strtolower($this->level)) {
            'junior' => 1.0,
            'middle' => 1.2,
            'senior' => 1.5,
            default  => 1.0
        };
        return $this->baseSalary * $mult;
    }

    public function createApplication(): string {
        return "пишет код на {$this->language}, уровень: {$this->level}";
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по паттернам и лучшим практикам";
    }

    public function describeRole(): string {
        return "{$this->createApplication()}, исправил {$this->bugsFixed} багов, {$this->speakAtWebinar()}";
    }
}

class Tester extends Employee implements WebinarSpeakerInterface {
    private array $testTypes;
    private int $coverage;
    private bool $canAutomate;

    public function __construct(string $firstName, string $lastName, float $baseSalary, array $testTypes, int $coverage, bool $canAutomate) {
        parent::__construct($firstName, $lastName, $baseSalary);
        $this->testTypes   = $testTypes;
        $this->coverage    = max(0, min(100, $coverage));
        $this->canAutomate = $canAutomate;
        $this->position    = "тестировщик";
    }

    public function getSalary(): float {
        return $this->baseSalary + ($this->canAutomate ? 500 : 0);
    }

    public function speakAtWebinar(): string {
        return "ведёт вебинары по качеству и тест-дизайну";
    }

    public function describeRole(): string {
        $types = implode(", ", $this->testTypes);
        $auto = $this->canAutomate ? "умеет автоматизировать тесты" : "ручное тестирование";
        return "проводит {$types} тестирование (покрытие {$this->coverage}%), {$auto}, {$this->speakAtWebinar()}";
    }
}


$staff = [
    new Director("Иван", "Иванов", 30000, "R&D", 10, 0.25),
    new Manager("Ольга", "Петрова", 20000, ["CRM", "Мобильное приложение"], 4, 2000),
    new Programmer("Павел", "Сидоров", 15000, "PHP", "Senior", 47),
    new Programmer("Алина", "Кузнецова", 12000, "JavaScript", "Middle", 23),
    new Tester("Виктор", "Романов", 11000, ["ручное", "авто"], 78, true),
];

$totalSalary = array_sum(array_map(fn($p) => $p->getSalary(), $staff));

foreach ($staff as $person) {
    echo $person . "\n";
}

echo "Общее количество сотрудников: " . count($staff) . ".\n";
echo "Общая сумма зарплат: " . number_format($totalSalary, 0, ',', ' ') . " попугаев.\n";