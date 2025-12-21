<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2PolicyDriftDetails extends \Google\Model
{
  
  public $detectedValue;
  
  public $expectedValue;
  
  public $field;

  
  public function setDetectedValue($detectedValue)
  {
    $this->detectedValue = $detectedValue;
  }
  
  public function getDetectedValue()
  {
    return $this->detectedValue;
  }
  
  public function setExpectedValue($expectedValue)
  {
    $this->expectedValue = $expectedValue;
  }
  
  public function getExpectedValue()
  {
    return $this->expectedValue;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GoogleCloudSecuritycenterV2PolicyDriftDetails::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2PolicyDriftDetails');
