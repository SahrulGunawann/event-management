<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskTriggerSpec extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const TYPE_RECURRING = 'RECURRING';
  
  public $disabled;
  
  public $maxRetries;
  
  public $schedule;
  
  public $startTime;
  
  public $type;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setMaxRetries($maxRetries)
  {
    $this->maxRetries = $maxRetries;
  }
  
  public function getMaxRetries()
  {
    return $this->maxRetries;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1TaskTriggerSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskTriggerSpec');
