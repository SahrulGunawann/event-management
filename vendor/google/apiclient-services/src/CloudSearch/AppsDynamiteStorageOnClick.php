<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageOnClick extends \Google\Model
{
  protected $actionType = AppsDynamiteStorageAction::class;
  protected $actionDataType = '';
  protected $hostAppActionType = HostAppActionMarkup::class;
  protected $hostAppActionDataType = '';
  protected $openDynamicLinkActionType = AppsDynamiteStorageAction::class;
  protected $openDynamicLinkActionDataType = '';
  protected $openLinkType = AppsDynamiteStorageOpenLink::class;
  protected $openLinkDataType = '';

  
  public function setAction(AppsDynamiteStorageAction $action)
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
  
  public function setOpenDynamicLinkAction(AppsDynamiteStorageAction $openDynamicLinkAction)
  {
    $this->openDynamicLinkAction = $openDynamicLinkAction;
  }
  
  public function getOpenDynamicLinkAction()
  {
    return $this->openDynamicLinkAction;
  }
  
  public function setOpenLink(AppsDynamiteStorageOpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
}


class_alias(AppsDynamiteStorageOnClick::class, 'Google_Service_CloudSearch_AppsDynamiteStorageOnClick');
