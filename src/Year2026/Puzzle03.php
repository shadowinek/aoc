<?php

namespace Shadowinek\AdventOfCode\Year2026;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle03 extends AbstractPuzzle
{
    private array $map = [];
    private array $trees = [];
    private int $size;

    private const string TREE = '#';
    private const string GROUND = '.';

    private function loadData(): void
    {
        foreach ($this->data as $line) {
            $this->map[] = str_split($line);
        }

        $this->size = count($this->map);

        foreach ($this->map as $row => $cols) {
            foreach ($cols as $col => $position) {
                if ($position === self::TREE) {
                    $this->trees[$row][$col] = $col;
                }
            }
        }
    }

    public function runPart01(): int
    {
        $this->loadData();

        $squares = 0;

        foreach ($this->trees as $row => $cols) {
            $currentTree = array_shift($cols);
            while ($currentTree !== null) {
                foreach ($cols as $col => $position) {
                    $delta = $position - $currentTree;

                    if (
                        $this->isTree($row, $currentTree + $delta)
                        && $this->isTree($row + $delta, $currentTree)
                        && $this->isTree($row + $delta, $currentTree + $delta)
                    ) {
                        $squares++;
                    }
                }

                $currentTree = array_shift($cols);
            }
        }

        return $squares;
    }

    private function isTree(int $row, int $col): bool
    {
        return isset($this->trees[$row][$col]);
    }

    public function runPart02(): int
    {
        $this->loadData();

        return 0;
    }
}
