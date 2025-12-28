<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupButton extends \Google\Model
{
  protected $imageButtonType = GoogleChatV1WidgetMarkupImageButton::class;
  protected $imageButtonDataType = '';
  protected $textButtonType = GoogleChatV1WidgetMarkupTextButton::class;
  protected $textButtonDataType = '';

  
  public function setImageButton(GoogleChatV1WidgetMarkupImageButton $imageButton)
  {
    $this->imageButton = $imageButton;
  }
  
  public function getImageButton()
  {
    return $this->imageButton;
  }
  
  public function setTextButton(GoogleChatV1WidgetMarkupTextButton $textButton)
  {
    $this->textButton = $textButton;
  }
  
  public function getTextButton()
  {
    return $this->textButton;
  }
}


class_alias(GoogleChatV1WidgetMarkupButton::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupButton');
