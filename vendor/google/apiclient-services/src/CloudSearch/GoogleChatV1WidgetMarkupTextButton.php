<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupTextButton extends \Google\Model
{
  protected $onClickType = GoogleChatV1WidgetMarkupOnClick::class;
  protected $onClickDataType = '';
  
  public $text;

  
  public function setOnClick(GoogleChatV1WidgetMarkupOnClick $onClick)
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


class_alias(GoogleChatV1WidgetMarkupTextButton::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupTextButton');
