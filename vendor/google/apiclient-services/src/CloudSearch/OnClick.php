<?php


namespace Google\Service\CloudSearch;

class OnClick extends \Google\Model
{
  protected $actionType = FormAction::class;
  protected $actionDataType = '';
  
  public $link;
  protected $openLinkType = OpenLink::class;
  protected $openLinkDataType = '';
  protected $openLinkActionType = FormAction::class;
  protected $openLinkActionDataType = '';

  
  public function setAction(FormAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setOpenLink(OpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
  
  public function setOpenLinkAction(FormAction $openLinkAction)
  {
    $this->openLinkAction = $openLinkAction;
  }
  
  public function getOpenLinkAction()
  {
    return $this->openLinkAction;
  }
}


class_alias(OnClick::class, 'Google_Service_CloudSearch_OnClick');
