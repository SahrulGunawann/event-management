<?php


namespace Google\Service\Bigquery;

class QueryTimelineSample extends \Google\Model
{
  
  public $activeUnits;
  
  public $completedUnits;
  
  public $elapsedMs;
  
  public $estimatedRunnableUnits;
  
  public $pendingUnits;
  
  public $shuffleRamUsageRatio;
  
  public $totalSlotMs;

  
  public function setActiveUnits($activeUnits)
  {
    $this->activeUnits = $activeUnits;
  }
  
  public function getActiveUnits()
  {
    return $this->activeUnits;
  }
  
  public function setCompletedUnits($completedUnits)
  {
    $this->completedUnits = $completedUnits;
  }
  
  public function getCompletedUnits()
  {
    return $this->completedUnits;
  }
  
  public function setElapsedMs($elapsedMs)
  {
    $this->elapsedMs = $elapsedMs;
  }
  
  public function getElapsedMs()
  {
    return $this->elapsedMs;
  }
  
  public function setEstimatedRunnableUnits($estimatedRunnableUnits)
  {
    $this->estimatedRunnableUnits = $estimatedRunnableUnits;
  }
  
  public function getEstimatedRunnableUnits()
  {
    return $this->estimatedRunnableUnits;
  }
  
  public function setPendingUnits($pendingUnits)
  {
    $this->pendingUnits = $pendingUnits;
  }
  
  public function getPendingUnits()
  {
    return $this->pendingUnits;
  }
  public function setShuffleRamUsageRatio($shuffleRamUsageRatio)
  {
    $this->shuffleRamUsageRatio = $shuffleRamUsageRatio;
  }
  public function getShuffleRamUsageRatio()
  {
    return $this->shuffleRamUsageRatio;
  }
  
  public function setTotalSlotMs($totalSlotMs)
  {
    $this->totalSlotMs = $totalSlotMs;
  }
  
  public function getTotalSlotMs()
  {
    return $this->totalSlotMs;
  }
}


class_alias(QueryTimelineSample::class, 'Google_Service_Bigquery_QueryTimelineSample');
