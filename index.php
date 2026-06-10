<?php
/**
 * Game of life exercise
 * Demostrates the gillder patten on 25*25 grid for 10 genration
 * PHP 8.2
 */

class GameOfLife
{
    private array $grid;
    private readonly int $rows;
    private readonly int $cols;

    public function __construct(int $rows, int $cols)
    {
        $this->rows = $rows;
        $this->cols = $cols;
        // Initialize a 25x25 grid
        $this->grid = array_fill(0, $rows, array_fill(0, $cols, 0));
    }
    // Initialize the glider pattern
    public function initializeGlider(): void
    {
        $this->grid[12][13] = 1;
        $this->grid[13][14] = 1;
        $this->grid[14][12] = 1;
        $this->grid[14][13] = 1;
        $this->grid[14][14] = 1;
    }

    public function tick(): void
    {
        // next generation logic
        // new empty grid
        $next = array_fill(0, $this->rows, array_fill(0, $this->cols, 0));

        // loop EVERY cell
        for ($r = 0; $r < $this->rows; $r++) {
            for ($c = 0; $c < $this->cols; $c++) {

                // Count live neighbours
                $count = $this->countNeighbours($r, $c);

                $isAlive = $this->grid[$r][$c] === 1; // Check if the current cell is alive
                //print_r($grid);
                //Apply Game of Life rules
                $next[$r][$c] = match(true) {
                    $isAlive && $count < 2    => 0, //current cell is alive and its neighbour cells are less than 2 then it dies
                    $isAlive && $count <= 3   => 1, //current cell is alive and its neighbour cells are less than 2 then it survives
                    $isAlive && $count > 3    => 0, //current cell is alive and its neighbour cells more than 2 then it dies
                    !$isAlive && $count === 3 => 1, //current cell is dead and its neighbour cells are exactly 3 then it becomes alive
                    default                   => 0
                };
            }

        }
        $this->grid = $next;
    }

    public function printGrid(int $generation): void
    {
        // display grid
        echo "<h3>Generation {$generation}</h3>";

        for ($r = 0; $r < $this->rows; $r++) {
            for ($c = 0; $c < $this->cols; $c++) {
                echo $this->grid[$r][$c] === 1 ? '■ ' : '· ';
            }
            echo "<br>";
        }

        echo "<br>";
    }

    // Count live neighbours around a cell
    private function countNeighbours(int $row, int $col): int
    {
        // count neighbours
        $count = 0;
        for ($dr = -1; $dr <= 1; $dr++) {
            for ($dc = -1; $dc <= 1; $dc++) {
                // skip the cell itself
                if ($dr === 0 && $dc === 0) {
                    continue;
                }
                $neighbourRow = $row + $dr;
                $neighbourCol = $col + $dc;

                if ($neighbourRow >= 0 && $neighbourRow < $this->rows && $neighbourCol >= 0 && $neighbourCol < $this->cols) //boundary check 
                {
                    if ($this->grid[$neighbourRow][$neighbourCol] === 1) { // checks alive cell
                        $count++;
                    }
                }
        
            }

        }
        return $count;
    }
}

$game = new GameOfLife(25, 25);

$game->initializeGlider();

for ($generation = 0; $generation <= 10; $generation++) {
    $game->printGrid($generation);
    $game->tick();
}