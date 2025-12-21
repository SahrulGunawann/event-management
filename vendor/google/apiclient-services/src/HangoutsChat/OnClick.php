<?php


namespace Google\Service\HangoutsChat;

class OnClick extends \Google\Model
{
  protected $actionType = FormAction::class;
  protected $actionDataType = '';
  protected $openLinkType = OpenLink::class;
  protected $openLinkDataType = '';

  
  public function setAction(FormAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setOpenLink(OpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
}


class_alias(OnClick::class, 'Google_Service_HangoutsChat_OnClick');
