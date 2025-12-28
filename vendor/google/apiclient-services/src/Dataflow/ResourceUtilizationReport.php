<?php


namespace Google\Service\Dataflow;

class ResourceUtilizationReport extends \Google\Collection
{
  protected $collection_key = 'memoryInfo';
  protected $containersType = ResourceUtilizationReport::class;
  protected $containersDataType = 'map';
  protected $cpuTimeType = CPUTime::class;
  protected $cpuTimeDataType = 'array';
  protected $gpuUsageType = GPUUsage::class;
  protected $gpuUsageDataType = 'array';
  protected $memoryInfoType = MemInfo::class;
  protected $memoryInfoDataType = 'array';

  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
  }
  
  public function setCpuTime($cpuTime)
  {
    $this->cpuTime = $cpuTime;
  }
  
  public function getCpuTime()
  {
    return $this->cpuTime;
  }
  
  public function setGpuUsage($gpuUsage)
  {
    $this->gpuUsage = $gpuUsage;
  }
  
  public function getGpuUsage()
  {
    return $this->gpuUsage;
  }
  
  public function setMemoryInfo($memoryInfo)
  {
    $this->memoryInfo = $memoryInfo;
  }
  
  public function getMemoryInfo()
  {
    return $this->memoryInfo;
  }
}


class_alias(ResourceUtilizationReport::class, 'Google_Service_Dataflow_ResourceUtilizationReport');
