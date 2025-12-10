<?php

namespace Shadowinek\AdventOfCode\Year2025;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle09 extends AbstractPuzzle
{
    private array $redTiles = [];
    private array $rectangles = [];

    private function loadData(): void
    {
        foreach ($this->data as $line) {
            [$x, $y] = explode(',', $line);
            $this->redTiles[$line] = [$x, $y];
        }
    }

    private function calculateRectangle(array $tile1, array $tile2): int
    {
        [$x1, $y1] = $tile1;
        [$x2, $y2] = $tile2;

        $width = abs($x2 - $x1) + 1;
        $height = abs($y2 - $y1) + 1;

        return $width * $height;
    }

    public function runPart01(): int
    {
        $this->loadData();

        $this->calculateRectangles();

        return max($this->rectangles);
    }

    private function calculateRectangles(): void
    {
        $redTiles = $this->redTiles;

        while ($tile1 = array_shift($redTiles)) {
            foreach ($redTiles as $key => $tile2) {
                $this->rectangles[implode(',', $tile1) . '#' . $key] = $this->calculateRectangle($tile1, $tile2);
            }
        }
    }


    public function runPart02(): int
    {
        // @todo finish implementation
        $this->loadData();

        $this->calculateRectangles();
        arsort($this->rectangles);

        foreach ($this->rectangles as $key => $value) {
            if ($this->isValid(...explode('#', $key))) {
                return $value;
            }
        }

        return 0;
    }

    private function isValid(string $key1, string $key2): bool
    {
        return true;
    }
}
