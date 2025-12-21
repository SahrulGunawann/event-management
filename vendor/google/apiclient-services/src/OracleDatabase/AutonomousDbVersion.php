<?php


namespace Google\Service\OracleDatabase;

class AutonomousDbVersion extends \Google\Model
{
  
  public const DB_WORKLOAD_DB_WORKLOAD_UNSPECIFIED = 'DB_WORKLOAD_UNSPECIFIED';
  
  public const DB_WORKLOAD_OLTP = 'OLTP';
  
  public const DB_WORKLOAD_DW = 'DW';
  
  public const DB_WORKLOAD_AJD = 'AJD';
  
  public const DB_WORKLOAD_APEX = 'APEX';
  
  public $dbWorkload;
  
  public $name;
  
  public $version;
  
  public $workloadUri;

  
  public function setDbWorkload($dbWorkload)
  {
    $this->dbWorkload = $dbWorkload;
  }
  
  public function getDbWorkload()
  {
    return $this->dbWorkload;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setWorkloadUri($workloadUri)
  {
    $this->workloadUri = $workloadUri;
  }
  
  public function getWorkloadUri()
  {
    return $this->workloadUri;
  }
}


class_alias(AutonomousDbVersion::class, 'Google_Service_OracleDatabase_AutonomousDbVersion');
