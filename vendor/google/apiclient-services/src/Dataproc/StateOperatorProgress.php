<?php


namespace Google\Service\Dataproc;

class StateOperatorProgress extends \Google\Model
{
  
  public $allRemovalsTimeMs;
  
  public $allUpdatesTimeMs;
  
  public $commitTimeMs;
  
  public $customMetrics;
  
  public $memoryUsedBytes;
  
  public $numRowsDroppedByWatermark;
  
  public $numRowsRemoved;
  
  public $numRowsTotal;
  
  public $numRowsUpdated;
  
  public $numShufflePartitions;
  
  public $numStateStoreInstances;
  
  public $operatorName;

  
  public function setAllRemovalsTimeMs($allRemovalsTimeMs)
  {
    $this->allRemovalsTimeMs = $allRemovalsTimeMs;
  }
  
  public function getAllRemovalsTimeMs()
  {
    return $this->allRemovalsTimeMs;
  }
  
  public function setAllUpdatesTimeMs($allUpdatesTimeMs)
  {
    $this->allUpdatesTimeMs = $allUpdatesTimeMs;
  }
  
  public function getAllUpdatesTimeMs()
  {
    return $this->allUpdatesTimeMs;
  }
  
  public function setCommitTimeMs($commitTimeMs)
  {
    $this->commitTimeMs = $commitTimeMs;
  }
  
  public function getCommitTimeMs()
  {
    return $this->commitTimeMs;
  }
  
  public function setCustomMetrics($customMetrics)
  {
    $this->customMetrics = $customMetrics;
  }
  
  public function getCustomMetrics()
  {
    return $this->customMetrics;
  }
  
  public function setMemoryUsedBytes($memoryUsedBytes)
  {
    $this->memoryUsedBytes = $memoryUsedBytes;
  }
  
  public function getMemoryUsedBytes()
  {
    return $this->memoryUsedBytes;
  }
  
  public function setNumRowsDroppedByWatermark($numRowsDroppedByWatermark)
  {
    $this->numRowsDroppedByWatermark = $numRowsDroppedByWatermark;
  }
  
  public function getNumRowsDroppedByWatermark()
  {
    return $this->numRowsDroppedByWatermark;
  }
  
  public function setNumRowsRemoved($numRowsRemoved)
  {
    $this->numRowsRemoved = $numRowsRemoved;
  }
  
  public function getNumRowsRemoved()
  {
    return $this->numRowsRemoved;
  }
  
  public function setNumRowsTotal($numRowsTotal)
  {
    $this->numRowsTotal = $numRowsTotal;
  }
  
  public function getNumRowsTotal()
  {
    return $this->numRowsTotal;
  }
  
  public function setNumRowsUpdated($numRowsUpdated)
  {
    $this->numRowsUpdated = $numRowsUpdated;
  }
  
  public function getNumRowsUpdated()
  {
    return $this->numRowsUpdated;
  }
  
  public function setNumShufflePartitions($numShufflePartitions)
  {
    $this->numShufflePartitions = $numShufflePartitions;
  }
  
  public function getNumShufflePartitions()
  {
    return $this->numShufflePartitions;
  }
  
  public function setNumStateStoreInstances($numStateStoreInstances)
  {
    $this->numStateStoreInstances = $numStateStoreInstances;
  }
  
  public function getNumStateStoreInstances()
  {
    return $this->numStateStoreInstances;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
}


class_alias(StateOperatorProgress::class, 'Google_Service_Dataproc_StateOperatorProgress');
