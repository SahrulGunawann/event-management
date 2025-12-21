<?php


namespace Google\Service\HangoutsChat;

class Button extends \Google\Model
{
  protected $imageButtonType = ImageButton::class;
  protected $imageButtonDataType = '';
  protected $textButtonType = TextButton::class;
  protected $textButtonDataType = '';

  
  public function setImageButton(ImageButton $imageButton)
  {
    $this->imageButton = $imageButton;
  }
  
  public function getImageButton()
  {
    return $this->imageButton;
  }
  
  public function setTextButton(TextButton $textButton)
  {
    $this->textButton = $textButton;
  }
  
  public function getTextButton()
  {
    return $this->textButton;
  }
}


class_alias(Button::class, 'Google_Service_HangoutsChat_Button');
