<?php


namespace Google\Service\AnalyticsReporting;

class CustomDimension extends \Google\Model
{
  
  public $index;
  
  public $value;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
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


class_alias(CustomDimension::class, 'Google_Service_AnalyticsReporting_CustomDimension');
