<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOnClick extends \Google\Model
{
  protected $actionType = AppsDynamiteSharedAction::class;
  protected $actionDataType = '';
  public $action;
  protected $hostAppActionType = HostAppActionMarkup::class;
  protected $hostAppActionDataType = '';
  public $hostAppAction;
  protected $openDynamicLinkActionType = AppsDynamiteSharedAction::class;
  protected $openDynamicLinkActionDataType = '';
  public $openDynamicLinkAction;
  protected $openLinkType = AppsDynamiteSharedOpenLink::class;
  protected $openLinkDataType = '';
  public $openLink;

  
  public function setAction(AppsDynamiteSharedAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setHostAppAction(HostAppActionMarkup $hostAppAction)
  {
    $this->hostAppAction = $hostAppAction;
  }
  
  public function getHostAppAction()
  {
    return $this->hostAppAction;
  }
  
  public function setOpenDynamicLinkAction(AppsDynamiteSharedAction $openDynamicLinkAction)
  {
    $this->openDynamicLinkAction = $openDynamicLinkAction;
  }
  
  public function getOpenDynamicLinkAction()
  {
    return $this->openDynamicLinkAction;
  }
  
  public function setOpenLink(AppsDynamiteSharedOpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
}


class_alias(AppsDynamiteSharedOnClick::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOnClick');
