<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerSourceConfig extends \Google\Model
{
  
  public $cdcStartPosition;
  
  public $maxConcurrentCdcConnections;
  
  public $maxConcurrentFullDumpConnections;
  
  public $skipFullDump;

  
  public function setCdcStartPosition($cdcStartPosition)
  {
    $this->cdcStartPosition = $cdcStartPosition;
  }
  
  public function getCdcStartPosition()
  {
    return $this->cdcStartPosition;
  }
  
  public function setMaxConcurrentCdcConnections($maxConcurrentCdcConnections)
  {
    $this->maxConcurrentCdcConnections = $maxConcurrentCdcConnections;
  }
  
  public function getMaxConcurrentCdcConnections()
  {
    return $this->maxConcurrentCdcConnections;
  }
  
  public function setMaxConcurrentFullDumpConnections($maxConcurrentFullDumpConnections)
  {
    $this->maxConcurrentFullDumpConnections = $maxConcurrentFullDumpConnections;
  }
  
  public function getMaxConcurrentFullDumpConnections()
  {
    return $this->maxConcurrentFullDumpConnections;
  }
  
  public function setSkipFullDump($skipFullDump)
  {
    $this->skipFullDump = $skipFullDump;
  }
  
  public function getSkipFullDump()
  {
    return $this->skipFullDump;
  }
}


class_alias(SqlServerSourceConfig::class, 'Google_Service_DatabaseMigrationService_SqlServerSourceConfig');
