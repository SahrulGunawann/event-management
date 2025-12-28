<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Value extends \Google\Model
{
  
  public $doubleValue;
  
  public $intValue;
  
  public $stringValue;

  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(GoogleCloudAiplatformV1Value::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Value');
