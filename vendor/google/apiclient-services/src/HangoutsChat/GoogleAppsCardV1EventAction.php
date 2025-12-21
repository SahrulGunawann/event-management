<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1EventAction extends \Google\Collection
{
  protected $collection_key = 'postEventTriggers';
  
  public $actionRuleId;
  protected $commonWidgetActionType = GoogleAppsCardV1CommonWidgetAction::class;
  protected $commonWidgetActionDataType = '';
  protected $postEventTriggersType = GoogleAppsCardV1Trigger::class;
  protected $postEventTriggersDataType = 'array';

  
  public function setActionRuleId($actionRuleId)
  {
    $this->actionRuleId = $actionRuleId;
  }
  
  public function getActionRuleId()
  {
    return $this->actionRuleId;
  }
  
  public function setCommonWidgetAction(GoogleAppsCardV1CommonWidgetAction $commonWidgetAction)
  {
    $this->commonWidgetAction = $commonWidgetAction;
  }
  
  public function getCommonWidgetAction()
  {
    return $this->commonWidgetAction;
  }
  
  public function setPostEventTriggers($postEventTriggers)
  {
    $this->postEventTriggers = $postEventTriggers;
  }
  
  public function getPostEventTriggers()
  {
    return $this->postEventTriggers;
  }
}


class_alias(GoogleAppsCardV1EventAction::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1EventAction');
