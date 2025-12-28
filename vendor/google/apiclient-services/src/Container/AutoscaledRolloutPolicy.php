<?php


namespace Google\Service\Container;

class AutoscaledRolloutPolicy extends \Google\Model
{
  
  public $waitForDrainDuration;

  
  public function setWaitForDrainDuration($waitForDrainDuration)
  {
    $this->waitForDrainDuration = $waitForDrainDuration;
  }
  
  public function getWaitForDrainDuration()
  {
    return $this->waitForDrainDuration;
  }
}


class_alias(AutoscaledRolloutPolicy::class, 'Google_Service_Container_AutoscaledRolloutPolicy');
