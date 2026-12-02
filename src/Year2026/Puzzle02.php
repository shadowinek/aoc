<?php

namespace Shadowinek\AdventOfCode\Year2026;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle02 extends AbstractPuzzle
{
    const string RED = 'r';
    const string ORANGE = 'o';
    const string YELLOW = 'y';
    const string GREEN = 'g';
    const string BLUE = 'b';
    const string VIOLET = 'v';

    const int STEPS = 6;

    private array $positions = [
        self::RED => 1,
        self::ORANGE => 2,
        self::YELLOW => 3,
        self::GREEN => 4,
        self::BLUE => 5,
        self::VIOLET => 6,
    ];

    private array $instructions = [];
    private function loadData(): void
    {
        $this->instructions = str_split($this->data[0]);
    }

    public function runPart01(): int
    {
        $this->loadData();

        $totalDistance = 0;
        $currentPosition = $this->positions[self::RED];

        foreach ($this->instructions as $instruction) {
            $newPosition = $this->positions[$instruction];
            $totalDistance += $this->getMoveBy($currentPosition, $newPosition);
            $currentPosition = $newPosition;
        }

        return $totalDistance;
    }

    private function getMoveBy(int $currentPosition, int $newPosition): int {
        if ($newPosition > $currentPosition) {
            $moveBy = $newPosition - $currentPosition;
        } elseif ($newPosition === $currentPosition) {
            $moveBy = self::STEPS;
        } else {
            $moveBy = self::STEPS - ($currentPosition - $newPosition);
        }

        return $moveBy;
    }

    public function runPart02(): int
    {
        $this->loadData();

        $totalDistance = 0;
        $currentPosition = $this->positions[self::RED];

        // Need to sort the instruction in reverse order, but instruction 'r'/'1' needs to be first, so I replace it with '7'
        foreach ($this->instructions as $instruction) {
            $pos = $this->positions[$instruction];
            $positions[] = $pos === 1 ? 7 : $pos;
        }

        rsort($positions);

        foreach ($positions as $newPosition) {
            $totalDistance += $this->getMoveBy($currentPosition, $newPosition);
            $currentPosition = $newPosition;
        }

        return $totalDistance;
    }
}
