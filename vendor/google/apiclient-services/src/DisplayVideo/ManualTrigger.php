<?php


namespace Google\Service\DisplayVideo;

class ManualTrigger extends \Google\Model
{
  
  public $activationDurationMinutes;
  
  public $advertiserId;
  
  public $displayName;
  
  public $latestActivationTime;
  
  public $name;
  
  public $state;
  
  public $triggerId;

  
  public function setActivationDurationMinutes($activationDurationMinutes)
  {
    $this->activationDurationMinutes = $activationDurationMinutes;
  }
  
  public function getActivationDurationMinutes()
  {
    return $this->activationDurationMinutes;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLatestActivationTime($latestActivationTime)
  {
    $this->latestActivationTime = $latestActivationTime;
  }
  
  public function getLatestActivationTime()
  {
    return $this->latestActivationTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
}


class_alias(ManualTrigger::class, 'Google_Service_DisplayVideo_ManualTrigger');
