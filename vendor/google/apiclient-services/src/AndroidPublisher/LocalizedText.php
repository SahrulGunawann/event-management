<?php


namespace Google\Service\AndroidPublisher;

class LocalizedText extends \Google\Model
{
  
  public $language;
  
  public $text;

  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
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


class_alias(LocalizedText::class, 'Google_Service_AndroidPublisher_LocalizedText');
