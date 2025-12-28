<?php


namespace Google\Service\Dataproc;

class ConsolidatedExecutorSummary extends \Google\Model
{
  
  public $activeTasks;
  
  public $completedTasks;
  
  public $count;
  
  public $diskUsed;
  
  public $failedTasks;
  
  public $isExcluded;
  
  public $maxMemory;
  protected $memoryMetricsType = MemoryMetrics::class;
  protected $memoryMetricsDataType = '';
  
  public $memoryUsed;
  
  public $rddBlocks;
  
  public $totalCores;
  
  public $totalDurationMillis;
  
  public $totalGcTimeMillis;
  
  public $totalInputBytes;
  
  public $totalShuffleRead;
  
  public $totalShuffleWrite;
  
  public $totalTasks;

  
  public function setActiveTasks($activeTasks)
  {
    $this->activeTasks = $activeTasks;
  }
  
  public function getActiveTasks()
  {
    return $this->activeTasks;
  }
  
  public function setCompletedTasks($completedTasks)
  {
    $this->completedTasks = $completedTasks;
  }
  
  public function getCompletedTasks()
  {
    return $this->completedTasks;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDiskUsed($diskUsed)
  {
    $this->diskUsed = $diskUsed;
  }
  
  public function getDiskUsed()
  {
    return $this->diskUsed;
  }
  
  public function setFailedTasks($failedTasks)
  {
    $this->failedTasks = $failedTasks;
  }
  
  public function getFailedTasks()
  {
    return $this->failedTasks;
  }
  
  public function setIsExcluded($isExcluded)
  {
    $this->isExcluded = $isExcluded;
  }
  
  public function getIsExcluded()
  {
    return $this->isExcluded;
  }
  
  public function setMaxMemory($maxMemory)
  {
    $this->maxMemory = $maxMemory;
  }
  
  public function getMaxMemory()
  {
    return $this->maxMemory;
  }
  
  public function setMemoryMetrics(MemoryMetrics $memoryMetrics)
  {
    $this->memoryMetrics = $memoryMetrics;
  }
  
  public function getMemoryMetrics()
  {
    return $this->memoryMetrics;
  }
  
  public function setMemoryUsed($memoryUsed)
  {
    $this->memoryUsed = $memoryUsed;
  }
  
  public function getMemoryUsed()
  {
    return $this->memoryUsed;
  }
  
  public function setRddBlocks($rddBlocks)
  {
    $this->rddBlocks = $rddBlocks;
  }
  
  public function getRddBlocks()
  {
    return $this->rddBlocks;
  }
  
  public function setTotalCores($totalCores)
  {
    $this->totalCores = $totalCores;
  }
  
  public function getTotalCores()
  {
    return $this->totalCores;
  }
  
  public function setTotalDurationMillis($totalDurationMillis)
  {
    $this->totalDurationMillis = $totalDurationMillis;
  }
  
  public function getTotalDurationMillis()
  {
    return $this->totalDurationMillis;
  }
  
  public function setTotalGcTimeMillis($totalGcTimeMillis)
  {
    $this->totalGcTimeMillis = $totalGcTimeMillis;
  }
  
  public function getTotalGcTimeMillis()
  {
    return $this->totalGcTimeMillis;
  }
  
  public function setTotalInputBytes($totalInputBytes)
  {
    $this->totalInputBytes = $totalInputBytes;
  }
  
  public function getTotalInputBytes()
  {
    return $this->totalInputBytes;
  }
  
  public function setTotalShuffleRead($totalShuffleRead)
  {
    $this->totalShuffleRead = $totalShuffleRead;
  }
  
  public function getTotalShuffleRead()
  {
    return $this->totalShuffleRead;
  }
  
  public function setTotalShuffleWrite($totalShuffleWrite)
  {
    $this->totalShuffleWrite = $totalShuffleWrite;
  }
  
  public function getTotalShuffleWrite()
  {
    return $this->totalShuffleWrite;
  }
  
  public function setTotalTasks($totalTasks)
  {
    $this->totalTasks = $totalTasks;
  }
  
  public function getTotalTasks()
  {
    return $this->totalTasks;
  }
}


class_alias(ConsolidatedExecutorSummary::class, 'Google_Service_Dataproc_ConsolidatedExecutorSummary');
