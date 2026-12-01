<?php

namespace Shadowinek\AdventOfCode\Year2026;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle01 extends AbstractPuzzle
{
    private array $boxes = [];

    private function loadData(): void
    {
        foreach ($this->data as $line) {
            if (!isset($this->boxes[$line])) {
                $this->boxes[$line] = 1;
            } else {
                $this->boxes[$line]++;
            }
        }
    }

    public function runPart01(): int
    {
        $this->loadData();

        asort($this->boxes);
        $boxes = array_keys($this->boxes);

        return array_pop($boxes) * array_pop($boxes) * array_pop($boxes);
    }

    public function runPart02(): int
    {
        $this->loadData();

        arsort($this->boxes);
        $boxes = array_keys($this->boxes);

        return array_pop($boxes) * array_pop($boxes) * array_pop($boxes);
    }
}
