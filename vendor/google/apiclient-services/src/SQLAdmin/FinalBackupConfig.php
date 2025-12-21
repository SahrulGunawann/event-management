<?php


namespace Google\Service\SQLAdmin;

class FinalBackupConfig extends \Google\Model
{
  
  public $enabled;
  
  public $retentionDays;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  
  public function getRetentionDays()
  {
    return $this->retentionDays;
  }
}


class_alias(FinalBackupConfig::class, 'Google_Service_SQLAdmin_FinalBackupConfig');
