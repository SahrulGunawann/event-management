<?php


namespace Google\Service\Baremetalsolution;

class Schedule extends \Google\Model
{
  
  public $crontabSpec;
  
  public $prefix;
  
  public $retentionCount;

  
  public function setCrontabSpec($crontabSpec)
  {
    $this->crontabSpec = $crontabSpec;
  }
  
  public function getCrontabSpec()
  {
    return $this->crontabSpec;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
  
  public function setRetentionCount($retentionCount)
  {
    $this->retentionCount = $retentionCount;
  }
  
  public function getRetentionCount()
  {
    return $this->retentionCount;
  }
}


class_alias(Schedule::class, 'Google_Service_Baremetalsolution_Schedule');
