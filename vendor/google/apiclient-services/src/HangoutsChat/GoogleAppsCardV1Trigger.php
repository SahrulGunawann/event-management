<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Trigger extends \Google\Model
{
  
  public $actionRuleId;

  
  public function setActionRuleId($actionRuleId)
  {
    $this->actionRuleId = $actionRuleId;
  }
  
  public function getActionRuleId()
  {
    return $this->actionRuleId;
  }
}


class_alias(GoogleAppsCardV1Trigger::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Trigger');
