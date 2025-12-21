<?php


namespace Google\Service\CloudHealthcare;

class Feature extends \Google\Model
{
  
  public $confidence;
  
  public $value;

  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  public function getConfidence()
  {
    return $this->confidence;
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


class_alias(Feature::class, 'Google_Service_CloudHealthcare_Feature');
