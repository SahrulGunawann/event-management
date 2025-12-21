<?php


namespace Google\Service\TagManager;

class RevertTriggerResponse extends \Google\Model
{
  protected $triggerType = Trigger::class;
  protected $triggerDataType = '';

  
  public function setTrigger(Trigger $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(RevertTriggerResponse::class, 'Google_Service_TagManager_RevertTriggerResponse');
