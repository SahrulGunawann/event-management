<?php


namespace Google\Service\BigtableAdmin;

class AutomatedBackupPolicy extends \Google\Model
{
  
  public $frequency;
  
  public $retentionPeriod;

  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setRetentionPeriod($retentionPeriod)
  {
    $this->retentionPeriod = $retentionPeriod;
  }
  
  public function getRetentionPeriod()
  {
    return $this->retentionPeriod;
  }
}


class_alias(AutomatedBackupPolicy::class, 'Google_Service_BigtableAdmin_AutomatedBackupPolicy');
