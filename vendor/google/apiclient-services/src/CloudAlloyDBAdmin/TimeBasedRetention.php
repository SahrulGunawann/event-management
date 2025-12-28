<?php


namespace Google\Service\CloudAlloyDBAdmin;

class TimeBasedRetention extends \Google\Model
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


class_alias(TimeBasedRetention::class, 'Google_Service_CloudAlloyDBAdmin_TimeBasedRetention');
