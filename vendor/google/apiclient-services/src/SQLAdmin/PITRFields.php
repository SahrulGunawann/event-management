<?php


namespace Google\Service\SQLAdmin;

class PITRFields extends \Google\Model
{
  
  public $enableBinLog;
  
  public $replicationLogArchivingEnabled;
  
  public $sqlserverPitrEnabled;
  
  public $transactionLogRetentionDays;

  
  public function setEnableBinLog($enableBinLog)
  {
    $this->enableBinLog = $enableBinLog;
  }
  
  public function getEnableBinLog()
  {
    return $this->enableBinLog;
  }
  
  public function setReplicationLogArchivingEnabled($replicationLogArchivingEnabled)
  {
    $this->replicationLogArchivingEnabled = $replicationLogArchivingEnabled;
  }
  
  public function getReplicationLogArchivingEnabled()
  {
    return $this->replicationLogArchivingEnabled;
  }
  
  public function setSqlserverPitrEnabled($sqlserverPitrEnabled)
  {
    $this->sqlserverPitrEnabled = $sqlserverPitrEnabled;
  }
  
  public function getSqlserverPitrEnabled()
  {
    return $this->sqlserverPitrEnabled;
  }
  
  public function setTransactionLogRetentionDays($transactionLogRetentionDays)
  {
    $this->transactionLogRetentionDays = $transactionLogRetentionDays;
  }
  
  public function getTransactionLogRetentionDays()
  {
    return $this->transactionLogRetentionDays;
  }
}


class_alias(PITRFields::class, 'Google_Service_SQLAdmin_PITRFields');
