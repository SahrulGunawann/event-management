<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildbotResourceUsage extends \Google\Model
{
  public $cpuUsedPercent;
  protected $diskUsageType = GoogleDevtoolsRemotebuildbotResourceUsageStat::class;
  protected $diskUsageDataType = '';
  protected $memoryUsageType = GoogleDevtoolsRemotebuildbotResourceUsageStat::class;
  protected $memoryUsageDataType = '';
  protected $totalDiskIoStatsType = GoogleDevtoolsRemotebuildbotResourceUsageIOStats::class;
  protected $totalDiskIoStatsDataType = '';

  public function setCpuUsedPercent($cpuUsedPercent)
  {
    $this->cpuUsedPercent = $cpuUsedPercent;
  }
  public function getCpuUsedPercent()
  {
    return $this->cpuUsedPercent;
  }
  
  public function setDiskUsage(GoogleDevtoolsRemotebuildbotResourceUsageStat $diskUsage)
  {
    $this->diskUsage = $diskUsage;
  }
  
  public function getDiskUsage()
  {
    return $this->diskUsage;
  }
  
  public function setMemoryUsage(GoogleDevtoolsRemotebuildbotResourceUsageStat $memoryUsage)
  {
    $this->memoryUsage = $memoryUsage;
  }
  
  public function getMemoryUsage()
  {
    return $this->memoryUsage;
  }
  
  public function setTotalDiskIoStats(GoogleDevtoolsRemotebuildbotResourceUsageIOStats $totalDiskIoStats)
  {
    $this->totalDiskIoStats = $totalDiskIoStats;
  }
  
  public function getTotalDiskIoStats()
  {
    return $this->totalDiskIoStats;
  }
}


class_alias(GoogleDevtoolsRemotebuildbotResourceUsage::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildbotResourceUsage');
