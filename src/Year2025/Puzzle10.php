<?php

namespace Shadowinek\AdventOfCode\Year2025;

use Shadowinek\AdventOfCode\AbstractPuzzle;

class Puzzle10 extends AbstractPuzzle
{
    private array $indicators = [];
    private array $joltages = [];
    private array $buttons = [];
    private array $counts = [];

    private function loadData(): void
    {
        foreach ($this->data as $i => $line) {
            $parts = explode(' ', $line);
            $indicator = str_split(array_shift($parts));

            $count = count($indicator);
            $this->counts[$i] = $count - 2;

            unset($indicator[0]);
            unset($indicator[$count - 1]);

            $bitwise = '';
            foreach ($indicator as $bit) {
                if ($bit === '.') {
                    $bitwise .= '0';
                } else {
                    $bitwise .= '1';
                }
            }

            $this->indicators[$i] = $bitwise;

            $joltage = array_pop($parts);
            $this->joltages[$i] = $this->parseNumbers($joltage);

            foreach ($parts as $button) {
                $bits = $this->parseNumbers($button);
                $a = array_fill(0, $this->counts[$i], 0);

                foreach ($bits as $bit) {
                    $a[$bit] = 1;
                }

                $this->buttons[$i][] = implode('', $a);
            }
        }
    }

    public function runPart01(): int
    {
        $this->loadData();

        foreach ($this->indicators as $i => $indicator) {
            $combinations = $this->findCombinations($indicator, $this->buttons[$i]);
        }

        return 0;
    }

    private function findCombinations(string $indicator, array $buttons): array
    {
        echo $indicator . PHP_EOL;
        print_r($buttons);

        $pressed = [];

        return [];
    }

    public function runPart02(): int
    {
        $this->loadData();

        return 0;
    }
}
