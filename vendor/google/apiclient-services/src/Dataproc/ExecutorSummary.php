<?php


namespace Google\Service\Dataproc;

class ExecutorSummary extends \Google\Collection
{
  protected $collection_key = 'excludedInStages';
  
  public $activeTasks;
  
  public $addTime;
  
  public $attributes;
  
  public $completedTasks;
  
  public $diskUsed;
  
  public $excludedInStages;
  
  public $executorId;
  
  public $executorLogs;
  
  public $failedTasks;
  
  public $hostPort;
  
  public $isActive;
  
  public $isExcluded;
  
  public $maxMemory;
  
  public $maxTasks;
  protected $memoryMetricsType = MemoryMetrics::class;
  protected $memoryMetricsDataType = '';
  
  public $memoryUsed;
  protected $peakMemoryMetricsType = ExecutorMetrics::class;
  protected $peakMemoryMetricsDataType = '';
  
  public $rddBlocks;
  
  public $removeReason;
  
  public $removeTime;
  
  public $resourceProfileId;
  protected $resourcesType = ResourceInformation::class;
  protected $resourcesDataType = 'map';
  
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
  
  public function setAddTime($addTime)
  {
    $this->addTime = $addTime;
  }
  
  public function getAddTime()
  {
    return $this->addTime;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCompletedTasks($completedTasks)
  {
    $this->completedTasks = $completedTasks;
  }
  
  public function getCompletedTasks()
  {
    return $this->completedTasks;
  }
  
  public function setDiskUsed($diskUsed)
  {
    $this->diskUsed = $diskUsed;
  }
  
  public function getDiskUsed()
  {
    return $this->diskUsed;
  }
  
  public function setExcludedInStages($excludedInStages)
  {
    $this->excludedInStages = $excludedInStages;
  }
  
  public function getExcludedInStages()
  {
    return $this->excludedInStages;
  }
  
  public function setExecutorId($executorId)
  {
    $this->executorId = $executorId;
  }
  
  public function getExecutorId()
  {
    return $this->executorId;
  }
  
  public function setExecutorLogs($executorLogs)
  {
    $this->executorLogs = $executorLogs;
  }
  
  public function getExecutorLogs()
  {
    return $this->executorLogs;
  }
  
  public function setFailedTasks($failedTasks)
  {
    $this->failedTasks = $failedTasks;
  }
  
  public function getFailedTasks()
  {
    return $this->failedTasks;
  }
  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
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
  
  public function setMaxTasks($maxTasks)
  {
    $this->maxTasks = $maxTasks;
  }
  
  public function getMaxTasks()
  {
    return $this->maxTasks;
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
  
  public function setPeakMemoryMetrics(ExecutorMetrics $peakMemoryMetrics)
  {
    $this->peakMemoryMetrics = $peakMemoryMetrics;
  }
  
  public function getPeakMemoryMetrics()
  {
    return $this->peakMemoryMetrics;
  }
  
  public function setRddBlocks($rddBlocks)
  {
    $this->rddBlocks = $rddBlocks;
  }
  
  public function getRddBlocks()
  {
    return $this->rddBlocks;
  }
  
  public function setRemoveReason($removeReason)
  {
    $this->removeReason = $removeReason;
  }
  
  public function getRemoveReason()
  {
    return $this->removeReason;
  }
  
  public function setRemoveTime($removeTime)
  {
    $this->removeTime = $removeTime;
  }
  
  public function getRemoveTime()
  {
    return $this->removeTime;
  }
  
  public function setResourceProfileId($resourceProfileId)
  {
    $this->resourceProfileId = $resourceProfileId;
  }
  
  public function getResourceProfileId()
  {
    return $this->resourceProfileId;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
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


class_alias(ExecutorSummary::class, 'Google_Service_Dataproc_ExecutorSummary');
