<?php


namespace Google\Service\MigrationCenterAPI;

class PerformanceSample extends \Google\Model
{
  protected $cpuType = CpuUsageSample::class;
  protected $cpuDataType = '';
  protected $diskType = DiskUsageSample::class;
  protected $diskDataType = '';
  protected $memoryType = MemoryUsageSample::class;
  protected $memoryDataType = '';
  protected $networkType = NetworkUsageSample::class;
  protected $networkDataType = '';
  
  public $sampleTime;

  
  public function setCpu(CpuUsageSample $cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setDisk(DiskUsageSample $disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setMemory(MemoryUsageSample $memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
  
  public function setNetwork(NetworkUsageSample $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setSampleTime($sampleTime)
  {
    $this->sampleTime = $sampleTime;
  }
  
  public function getSampleTime()
  {
    return $this->sampleTime;
  }
}


class_alias(PerformanceSample::class, 'Google_Service_MigrationCenterAPI_PerformanceSample');
