<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1OnClick extends \Google\Model
{
  protected $actionType = GoogleAppsCardV1Action::class;
  protected $actionDataType = '';
  protected $cardType = GoogleAppsCardV1Card::class;
  protected $cardDataType = '';
  protected $openDynamicLinkActionType = GoogleAppsCardV1Action::class;
  protected $openDynamicLinkActionDataType = '';
  protected $openLinkType = GoogleAppsCardV1OpenLink::class;
  protected $openLinkDataType = '';
  protected $overflowMenuType = GoogleAppsCardV1OverflowMenu::class;
  protected $overflowMenuDataType = '';

  
  public function setAction(GoogleAppsCardV1Action $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCard(GoogleAppsCardV1Card $card)
  {
    $this->card = $card;
  }
  
  public function getCard()
  {
    return $this->card;
  }
  
  public function setOpenDynamicLinkAction(GoogleAppsCardV1Action $openDynamicLinkAction)
  {
    $this->openDynamicLinkAction = $openDynamicLinkAction;
  }
  
  public function getOpenDynamicLinkAction()
  {
    return $this->openDynamicLinkAction;
  }
  
  public function setOpenLink(GoogleAppsCardV1OpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
  
  public function setOverflowMenu(GoogleAppsCardV1OverflowMenu $overflowMenu)
  {
    $this->overflowMenu = $overflowMenu;
  }
  
  public function getOverflowMenu()
  {
    return $this->overflowMenu;
  }
}


class_alias(GoogleAppsCardV1OnClick::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1OnClick');
