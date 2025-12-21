<?php


namespace Google\Service\MigrationCenterAPI;

class DailyResourceUsageAggregation extends \Google\Model
{
  protected $cpuType = DailyResourceUsageAggregationCPU::class;
  protected $cpuDataType = '';
  protected $dateType = Date::class;
  protected $dateDataType = '';
  protected $diskType = DailyResourceUsageAggregationDisk::class;
  protected $diskDataType = '';
  protected $memoryType = DailyResourceUsageAggregationMemory::class;
  protected $memoryDataType = '';
  protected $networkType = DailyResourceUsageAggregationNetwork::class;
  protected $networkDataType = '';

  
  public function setCpu(DailyResourceUsageAggregationCPU $cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setDisk(DailyResourceUsageAggregationDisk $disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setMemory(DailyResourceUsageAggregationMemory $memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
  
  public function setNetwork(DailyResourceUsageAggregationNetwork $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(DailyResourceUsageAggregation::class, 'Google_Service_MigrationCenterAPI_DailyResourceUsageAggregation');
