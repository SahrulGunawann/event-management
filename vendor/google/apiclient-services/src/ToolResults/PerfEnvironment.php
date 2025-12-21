<?php


namespace Google\Service\ToolResults;

class PerfEnvironment extends \Google\Model
{
  protected $cpuInfoType = CPUInfo::class;
  protected $cpuInfoDataType = '';
  protected $memoryInfoType = MemoryInfo::class;
  protected $memoryInfoDataType = '';

  
  public function setCpuInfo(CPUInfo $cpuInfo)
  {
    $this->cpuInfo = $cpuInfo;
  }
  
  public function getCpuInfo()
  {
    return $this->cpuInfo;
  }
  
  public function setMemoryInfo(MemoryInfo $memoryInfo)
  {
    $this->memoryInfo = $memoryInfo;
  }
  
  public function getMemoryInfo()
  {
    return $this->memoryInfo;
  }
}


class_alias(PerfEnvironment::class, 'Google_Service_ToolResults_PerfEnvironment');
