<?php


namespace Google\Service\Backupdr;

class PitrSettings extends \Google\Model
{
  
  public $retentionDays;

  
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  
  public function getRetentionDays()
  {
    return $this->retentionDays;
  }
}


class_alias(PitrSettings::class, 'Google_Service_Backupdr_PitrSettings');
