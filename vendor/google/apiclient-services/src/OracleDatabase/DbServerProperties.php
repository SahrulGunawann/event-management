<?php


namespace Google\Service\OracleDatabase;

class DbServerProperties extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'dbNodeIds';
  
  public $dbNodeIds;
  
  public $dbNodeStorageSizeGb;
  
  public $maxDbNodeStorageSizeGb;
  
  public $maxMemorySizeGb;
  
  public $maxOcpuCount;
  
  public $memorySizeGb;
  
  public $ocid;
  
  public $ocpuCount;
  
  public $state;
  
  public $vmCount;

  
  public function setDbNodeIds($dbNodeIds)
  {
    $this->dbNodeIds = $dbNodeIds;
  }
  
  public function getDbNodeIds()
  {
    return $this->dbNodeIds;
  }
  
  public function setDbNodeStorageSizeGb($dbNodeStorageSizeGb)
  {
    $this->dbNodeStorageSizeGb = $dbNodeStorageSizeGb;
  }
  
  public function getDbNodeStorageSizeGb()
  {
    return $this->dbNodeStorageSizeGb;
  }
  
  public function setMaxDbNodeStorageSizeGb($maxDbNodeStorageSizeGb)
  {
    $this->maxDbNodeStorageSizeGb = $maxDbNodeStorageSizeGb;
  }
  
  public function getMaxDbNodeStorageSizeGb()
  {
    return $this->maxDbNodeStorageSizeGb;
  }
  
  public function setMaxMemorySizeGb($maxMemorySizeGb)
  {
    $this->maxMemorySizeGb = $maxMemorySizeGb;
  }
  
  public function getMaxMemorySizeGb()
  {
    return $this->maxMemorySizeGb;
  }
  
  public function setMaxOcpuCount($maxOcpuCount)
  {
    $this->maxOcpuCount = $maxOcpuCount;
  }
  
  public function getMaxOcpuCount()
  {
    return $this->maxOcpuCount;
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
  
  public function setVmCount($vmCount)
  {
    $this->vmCount = $vmCount;
  }
  
  public function getVmCount()
  {
    return $this->vmCount;
  }
}


class_alias(DbServerProperties::class, 'Google_Service_OracleDatabase_DbServerProperties');
