<?php


namespace Google\Service\HangoutsChat;

class TextParagraph extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(TextParagraph::class, 'Google_Service_HangoutsChat_TextParagraph');
