<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Schedule extends \Google\Model
{
  
  public $cronExpression;
  
  public $description;
  
  public $disabled;
  
  public $durationSec;
  
  public $minNodeCount;
  
  public $name;
  
  public $timeZone;

  
  public function setCronExpression($cronExpression)
  {
    $this->cronExpression = $cronExpression;
  }
  
  public function getCronExpression()
  {
    return $this->cronExpression;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDurationSec($durationSec)
  {
    $this->durationSec = $durationSec;
  }
  
  public function getDurationSec()
  {
    return $this->durationSec;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(Schedule::class, 'Google_Service_CloudAlloyDBAdmin_Schedule');
