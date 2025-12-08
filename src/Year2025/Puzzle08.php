<?php

namespace Shadowinek\AdventOfCode\Year2025;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle08 extends AbstractPuzzle
{
    /** @var Box[] */
    private array $boxes = [];
    /** @var Group[] */
    private array $groups = [];
    private array $distances = [];
    private const int SCALE = 2;
    private int $loops;

    private function loadData(): void
    {
        $this->loops = count($this->data) > 20 ? 1000 : 10;

        foreach ($this->data as $i => $line) {
            $box = new Box($line);
            $this->boxes[$box->name] = $box;
            $group = new Group($i);
            $group->add($box);
            $this->groups[$i] = $group;
        }

        echo "Calculating distances...\n";

        $boxes = $this->boxes;

        while ($boxA = array_shift($boxes)) {
            foreach ($boxes as $boxB) {
                $distance = $this->calculateDistance($boxA, $boxB);
                $this->distances[$boxA->name . '#' . $boxB->name] = $distance;
            }
        }

        asort($this->distances);
    }

    private function calculateDistance(Box $a, Box $b): int
    {
        return bcsqrt(
            bcadd(
                bcadd(
                    bcpow(
                        bcsub($a->x, $b->x, self::SCALE), 2
                    ),
                    bcpow(
                        bcsub($a->y, $b->y, self::SCALE), 2
                    ),
                ),
                bcpow(
                    bcsub($a->z, $b->z, self::SCALE), 2
                )
            )
        );
    }

    public function runPart01(): int
    {
        $this->loadData();

        $keys = array_keys($this->distances);

        echo "Grouping boxes...\n";

        for ($i = 0; $i < $this->loops; $i++) {
            $key = array_shift($keys);
            [$boxAName, $boxBName] = explode('#', $key);
            $boxA = $this->boxes[$boxAName];
            $boxB = $this->boxes[$boxBName];

            if ($boxA->group->id !== $boxB->group->id) {
                $groupA = $boxA->group;
                $groupB = $boxB->group;

                foreach ($groupB->boxes as $box) {
                    $groupA->add($box);
                }

                unset($this->groups[$groupB->id]);
                unset($groupB);
            }
        }

        $counts = [];

        foreach ($this->groups as $group) {
            $counts[] = $group->getSize();
        }

        rsort($counts);

        return $counts[0] * $counts[1] * $counts[2];
    }

    public function runPart02(): int
    {
        $this->loadData();

        $keys = array_keys($this->distances);

        echo "Grouping boxes...\n";

        while (count($this->groups) > 1) {
            $key = array_shift($keys);
            [$boxAName, $boxBName] = explode('#', $key);
            $boxA = $this->boxes[$boxAName];
            $boxB = $this->boxes[$boxBName];

            if ($boxA->group->id !== $boxB->group->id) {
                $groupA = $boxA->group;
                $groupB = $boxB->group;

                foreach ($groupB->boxes as $box) {
                    $groupA->add($box);
                }

                unset($this->groups[$groupB->id]);
                unset($groupB);
            }
        }

        return $boxA->x * $boxB->x;
    }
}

class Box
{
    public ?Group $group = null;
    public string $name;
    public int $x;
    public int $y;
    public int $z;

    public function __construct(
        string $coords
    )
    {
        [$x, $y, $z] = explode(',', $coords);
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
        $this->name = implode('-', [$x, $y, $z]);
    }
}

class Group
{
    /** @var Box[] */
    public array $boxes = [];

    public function __construct(
        public int $id
    )
    {
    }

    public function add(Box $box): void
    {
        $this->boxes[$box->name] = $box;
        $box->group = $this;
    }

    public function getSize(): int
    {
        return count($this->boxes);
    }
}

