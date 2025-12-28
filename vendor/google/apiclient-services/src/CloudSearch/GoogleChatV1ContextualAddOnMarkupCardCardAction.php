<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1ContextualAddOnMarkupCardCardAction extends \Google\Model
{
  
  public $actionLabel;
  protected $onClickType = GoogleChatV1WidgetMarkupOnClick::class;
  protected $onClickDataType = '';

  
  public function setActionLabel($actionLabel)
  {
    $this->actionLabel = $actionLabel;
  }
  
  public function getActionLabel()
  {
    return $this->actionLabel;
  }
  
  public function setOnClick(GoogleChatV1WidgetMarkupOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(GoogleChatV1ContextualAddOnMarkupCardCardAction::class, 'Google_Service_CloudSearch_GoogleChatV1ContextualAddOnMarkupCardCardAction');
