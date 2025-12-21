<?php


namespace Google\Service\OracleDatabase;

class SourceConfig extends \Google\Model
{
  
  public $automaticBackupsReplicationEnabled;
  
  public $autonomousDatabase;

  
  public function setAutomaticBackupsReplicationEnabled($automaticBackupsReplicationEnabled)
  {
    $this->automaticBackupsReplicationEnabled = $automaticBackupsReplicationEnabled;
  }
  
  public function getAutomaticBackupsReplicationEnabled()
  {
    return $this->automaticBackupsReplicationEnabled;
  }
  
  public function setAutonomousDatabase($autonomousDatabase)
  {
    $this->autonomousDatabase = $autonomousDatabase;
  }
  
  public function getAutonomousDatabase()
  {
    return $this->autonomousDatabase;
  }
}


class_alias(SourceConfig::class, 'Google_Service_OracleDatabase_SourceConfig');
