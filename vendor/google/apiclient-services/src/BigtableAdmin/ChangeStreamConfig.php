<?php


namespace Google\Service\BigtableAdmin;

class ChangeStreamConfig extends \Google\Model
{
  
  public $retentionPeriod;

  
  public function setRetentionPeriod($retentionPeriod)
  {
    $this->retentionPeriod = $retentionPeriod;
  }
  
  public function getRetentionPeriod()
  {
    return $this->retentionPeriod;
  }
}


class_alias(ChangeStreamConfig::class, 'Google_Service_BigtableAdmin_ChangeStreamConfig');
