<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSCategoryStatsSingleCategoryStats extends \Google\Model
{
  
  public $count;
  
  public $value;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(XPSCategoryStatsSingleCategoryStats::class, 'Google_Service_CloudNaturalLanguage_XPSCategoryStatsSingleCategoryStats');
