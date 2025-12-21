<?php


namespace Google\Service\HangoutsChat;

class TextButton extends \Google\Model
{
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';
  
  public $text;

  
  public function setOnClick(OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(TextButton::class, 'Google_Service_HangoutsChat_TextButton');
