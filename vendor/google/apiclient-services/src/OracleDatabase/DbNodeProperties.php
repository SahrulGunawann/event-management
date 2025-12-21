<?php


namespace Google\Service\OracleDatabase;

class DbNodeProperties extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $createTime;
  
  public $dbNodeStorageSizeGb;
  
  public $dbServerOcid;
  
  public $hostname;
  
  public $memorySizeGb;
  
  public $ocid;
  
  public $ocpuCount;
  
  public $state;
  
  public $totalCpuCoreCount;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDbNodeStorageSizeGb($dbNodeStorageSizeGb)
  {
    $this->dbNodeStorageSizeGb = $dbNodeStorageSizeGb;
  }
  
  public function getDbNodeStorageSizeGb()
  {
    return $this->dbNodeStorageSizeGb;
  }
  
  public function setDbServerOcid($dbServerOcid)
  {
    $this->dbServerOcid = $dbServerOcid;
  }
  
  public function getDbServerOcid()
  {
    return $this->dbServerOcid;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setOcpuCount($ocpuCount)
  {
    $this->ocpuCount = $ocpuCount;
  }
  
  public function getOcpuCount()
  {
    return $this->ocpuCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTotalCpuCoreCount($totalCpuCoreCount)
  {
    $this->totalCpuCoreCount = $totalCpuCoreCount;
  }
  
  public function getTotalCpuCoreCount()
  {
    return $this->totalCpuCoreCount;
  }
}


class_alias(DbNodeProperties::class, 'Google_Service_OracleDatabase_DbNodeProperties');
