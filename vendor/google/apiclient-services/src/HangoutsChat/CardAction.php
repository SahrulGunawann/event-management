<?php


namespace Google\Service\HangoutsChat;

class CardAction extends \Google\Model
{
  
  public $actionLabel;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';

  
  public function setActionLabel($actionLabel)
  {
    $this->actionLabel = $actionLabel;
  }
  
  public function getActionLabel()
  {
    return $this->actionLabel;
  }
  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(CardAction::class, 'Google_Service_HangoutsChat_CardAction');
