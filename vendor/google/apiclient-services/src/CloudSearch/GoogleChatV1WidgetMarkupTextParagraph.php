<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupTextParagraph extends \Google\Model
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


class_alias(GoogleChatV1WidgetMarkupTextParagraph::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupTextParagraph');
