<?php


namespace Google\Service\BusinessProfilePerformance;

class InsightsValue extends \Google\Model
{
  
  public $threshold;
  
  public $value;

  
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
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


class_alias(InsightsValue::class, 'Google_Service_BusinessProfilePerformance_InsightsValue');
