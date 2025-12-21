<?php


namespace Google\Service\AndroidEnterprise;

class LocalizedText extends \Google\Model
{
  
  public $locale;
  
  public $text;

  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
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


class_alias(LocalizedText::class, 'Google_Service_AndroidEnterprise_LocalizedText');
