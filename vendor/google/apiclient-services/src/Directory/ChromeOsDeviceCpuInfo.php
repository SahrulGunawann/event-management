<?php


namespace Google\Service\Directory;

class ChromeOsDeviceCpuInfo extends \Google\Collection
{
  protected $collection_key = 'logicalCpus';
  
  public $architecture;
  protected $logicalCpusType = ChromeOsDeviceCpuInfoLogicalCpus::class;
  protected $logicalCpusDataType = 'array';
  
  public $maxClockSpeedKhz;
  
  public $model;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setLogicalCpus($logicalCpus)
  {
    $this->logicalCpus = $logicalCpus;
  }
  
  public function getLogicalCpus()
  {
    return $this->logicalCpus;
  }
  
  public function setMaxClockSpeedKhz($maxClockSpeedKhz)
  {
    $this->maxClockSpeedKhz = $maxClockSpeedKhz;
  }
  
  public function getMaxClockSpeedKhz()
  {
    return $this->maxClockSpeedKhz;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(ChromeOsDeviceCpuInfo::class, 'Google_Service_Directory_ChromeOsDeviceCpuInfo');
