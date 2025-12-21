<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1CommonWidgetAction extends \Google\Model
{
  protected $updateVisibilityActionType = GoogleAppsCardV1UpdateVisibilityAction::class;
  protected $updateVisibilityActionDataType = '';

  
  public function setUpdateVisibilityAction(GoogleAppsCardV1UpdateVisibilityAction $updateVisibilityAction)
  {
    $this->updateVisibilityAction = $updateVisibilityAction;
  }
  
  public function getUpdateVisibilityAction()
  {
    return $this->updateVisibilityAction;
  }
}


class_alias(GoogleAppsCardV1CommonWidgetAction::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1CommonWidgetAction');
