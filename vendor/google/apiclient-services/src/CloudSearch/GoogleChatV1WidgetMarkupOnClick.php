<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupOnClick extends \Google\Model
{
  protected $actionType = GoogleChatV1WidgetMarkupFormAction::class;
  protected $actionDataType = '';
  protected $openLinkType = GoogleChatV1WidgetMarkupOpenLink::class;
  protected $openLinkDataType = '';

  
  public function setAction(GoogleChatV1WidgetMarkupFormAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setOpenLink(GoogleChatV1WidgetMarkupOpenLink $openLink)
  {
    $this->openLink = $openLink;
  }
  
  public function getOpenLink()
  {
    return $this->openLink;
  }
}


class_alias(GoogleChatV1WidgetMarkupOnClick::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupOnClick');
