<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1UpdateVisibilityAction extends \Google\Model
{
  
  public const VISIBILITY_VISIBILITY_UNSPECIFIED = 'VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_VISIBLE = 'VISIBLE';
  
  public const VISIBILITY_HIDDEN = 'HIDDEN';
  
  public $visibility;

  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(GoogleAppsCardV1UpdateVisibilityAction::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1UpdateVisibilityAction');
