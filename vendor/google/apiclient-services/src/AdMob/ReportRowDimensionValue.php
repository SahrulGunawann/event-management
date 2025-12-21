<?php


namespace Google\Service\AdMob;

class ReportRowDimensionValue extends \Google\Model
{
  
  public $displayLabel;
  
  public $value;

  
  public function setDisplayLabel($displayLabel)
  {
    $this->displayLabel = $displayLabel;
  }
  
  public function getDisplayLabel()
  {
    return $this->displayLabel;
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


class_alias(ReportRowDimensionValue::class, 'Google_Service_AdMob_ReportRowDimensionValue');
