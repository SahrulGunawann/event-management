<?php


namespace Google\Service\SQLAdmin;

class SqlOutOfDiskReport extends \Google\Model
{
  
  public const SQL_OUT_OF_DISK_STATE_SQL_OUT_OF_DISK_STATE_UNSPECIFIED = 'SQL_OUT_OF_DISK_STATE_UNSPECIFIED';
  
  public const SQL_OUT_OF_DISK_STATE_NORMAL = 'NORMAL';
  
  public const SQL_OUT_OF_DISK_STATE_SOFT_SHUTDOWN = 'SOFT_SHUTDOWN';
  
  public $sqlMinRecommendedIncreaseSizeGb;
  
  public $sqlOutOfDiskState;

  
  public function setSqlMinRecommendedIncreaseSizeGb($sqlMinRecommendedIncreaseSizeGb)
  {
    $this->sqlMinRecommendedIncreaseSizeGb = $sqlMinRecommendedIncreaseSizeGb;
  }
  
  public function getSqlMinRecommendedIncreaseSizeGb()
  {
    return $this->sqlMinRecommendedIncreaseSizeGb;
  }
  
  public function setSqlOutOfDiskState($sqlOutOfDiskState)
  {
    $this->sqlOutOfDiskState = $sqlOutOfDiskState;
  }
  
  public function getSqlOutOfDiskState()
  {
    return $this->sqlOutOfDiskState;
  }
}


class_alias(SqlOutOfDiskReport::class, 'Google_Service_SQLAdmin_SqlOutOfDiskReport');
