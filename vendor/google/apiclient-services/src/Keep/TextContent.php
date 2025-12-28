<?php


namespace Google\Service\Keep;

class TextContent extends \Google\Model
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


class_alias(TextContent::class, 'Google_Service_Keep_TextContent');
