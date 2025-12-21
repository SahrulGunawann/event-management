<?php


namespace Google\Service\Forms;

class TextLink extends \Google\Model
{
  
  public $displayText;
  
  public $uri;

  
  public function setDisplayText($displayText)
  {
    $this->displayText = $displayText;
  }
  
  public function getDisplayText()
  {
    return $this->displayText;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(TextLink::class, 'Google_Service_Forms_TextLink');
