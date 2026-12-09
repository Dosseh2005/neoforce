<?php

namespace App\Enums;

enum Goal: string
{
    case MuscleGain = 'muscle_gain';
    case Strength = 'strength';
    case WeightLoss = 'weight_loss';
    case Fitness = 'fitness';
}
