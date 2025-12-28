<?php


namespace Google\Service\Vision;

class WebLabel extends \Google\Model
{
  
  public $label;
  
  public $languageCode;

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(WebLabel::class, 'Google_Service_Vision_WebLabel');
