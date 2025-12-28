<?php


namespace Google\Service\DisplayVideo;

class NegativeKeyword extends \Google\Model
{
  
  public $keywordValue;
  
  public $name;

  
  public function setKeywordValue($keywordValue)
  {
    $this->keywordValue = $keywordValue;
  }
  
  public function getKeywordValue()
  {
    return $this->keywordValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(NegativeKeyword::class, 'Google_Service_DisplayVideo_NegativeKeyword');
