<?php

declare(strict_types=1);

namespace TennisGame;

class TennisGame1 implements TennisGame
{
    private int $player1Score = 0;

    private int $player2Score = 0;

    private string $score = '';

    public function __construct(
        private string $player1Name,
        private string $player2Name
    ) {
    }

    public function wonPoint(string $playerName): void
    {
        if ($playerName === 'player1') {
            $this->player1Score++;
        } else {
            $this->player2Score++;
        }
    }

    private function matchScore(int $playerScore): string
    {
        return match ($playerScore) {
            0 => 'Love-All',
            1 => 'Fifteen-All',
            2 => 'Thirty-All',
            default => 'Deuce',
        };
    }
    public function getScore(): string
    {
        if ($this->player1Score === $this->player2Score) {
            $this->score = $this->matchScore($this->player1Score);
        } elseif ($this->player1Score >= 4 || $this->player2Score >= 4) {
            $minusResult = $this->player1Score - $this->player2Score;
            if ($minusResult === 1) {
                $this->score = 'Advantage player1';
            } elseif ($minusResult === -1) {
                $this->score = 'Advantage player2';
            } elseif ($minusResult >= 2) {
                $this->score = 'Win for player1';
            } else {
                $this->score = 'Win for player2';
            }
        } else {
            for ($i = 1; $i < 3; $i++) {
                if ($i === 1) {
                    $tempScore = $this->player1Score;
                } else {
                    $this->score .= '-';
                    $tempScore = $this->player2Score;
                }
                switch ($tempScore) {
                    case 0:
                        $this->score .= 'Love';
                        break;
                    case 1:
                        $this->score .= 'Fifteen';
                        break;
                    case 2:
                        $this->score .= 'Thirty';
                        break;
                    case 3:
                        $this->score .= 'Forty';
                        break;
                }
            }
        }
        return $this->score;
    }
}
