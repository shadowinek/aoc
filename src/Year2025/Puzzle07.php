<?php

namespace Shadowinek\AdventOfCode\Year2025;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle07 extends AbstractPuzzle
{
    private array $map = [];
    private int $maxRow;
    private int $maxCol;
    private const string START = 'S';
    private const string BEAM = '|';
    private const string SPLITTER = '^';

    private function loadData(): void
    {
        $this->maxRow = count($this->data);

        foreach ($this->data as $i => $line) {
            $this->map[$i] = str_split($line);
        }

        $this->maxCol = count($this->map[$i]);
    }

    public function runPart01(): int
    {
        $this->loadData();

        $this->print();

        $split = 0;

        for ($row = 0; $row < $this->maxRow; $row++) {
            for ($col = 0; $col < $this->maxCol; $col++) {
                $cell = $this->map[$row][$col];

                switch ($cell) {
                    case self::START:
                        $this->map[$row + 1][$col] = self::BEAM;
                        break;
                    case self::BEAM:
                        if (isset($this->map[$row + 1][$col])) {
                            if ($this->map[$row + 1][$col] === self::SPLITTER) {
                                $this->map[$row + 1][$col - 1] = self::BEAM;
                                $this->map[$row + 1][$col + 1] = self::BEAM;
                                $split++;
                            } else {
                                $this->map[$row + 1][$col] = self::BEAM;
                            }
                        }
                        break;
                    default:
                        // do nothing
                        break;
                }
            }
        }

        $this->print();

        return $split;
    }

    public function runPart02(): int
    {
        $this->loadData();
        $this->print();

        $timelineCols = array_fill(0, $this->maxCol, 0);
        $timelines = array_fill(0, $this->maxRow, $timelineCols);

        for ($row = 0; $row < $this->maxRow; $row++) {
            for ($col = 0; $col < $this->maxCol; $col++) {
                $cell = $this->map[$row][$col];

                switch ($cell) {
                    case self::START:
                        $this->map[$row + 1][$col] = self::BEAM;
                        $timelines[$row + 1][$col] = 1;
                        break;
                    case self::BEAM:
                        if (isset($this->map[$row + 1][$col])) {
                            if ($this->map[$row + 1][$col] === self::SPLITTER) {
                                $this->map[$row + 1][$col - 1] = self::BEAM;
                                $this->map[$row + 1][$col + 1] = self::BEAM;
                                $timelines[$row + 1][$col - 1] += $timelines[$row][$col];
                                $timelines[$row + 1][$col + 1] += $timelines[$row][$col];
                            } else {
                                $this->map[$row + 1][$col] = self::BEAM;
                                $timelines[$row + 1][$col] += $timelines[$row][$col];
                            }
                        }
                        break;
                    default:
                        // do nothing
                        break;
                }
            }
        }

        $this->print();

        return array_sum($timelines[$this->maxRow - 1]);
    }

    private
    function print(): void
    {
        for ($i = 0; $i < $this->maxRow; $i++) {
            for ($j = 0; $j < $this->maxCol; $j++) {
                echo $this->map[$i][$j];
            }

            echo PHP_EOL;
        }

        echo PHP_EOL;
    }
}
