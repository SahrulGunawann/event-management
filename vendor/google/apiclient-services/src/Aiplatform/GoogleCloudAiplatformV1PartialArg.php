<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PartialArg extends \Google\Model
{
  
  public const NULL_VALUE_NULL_VALUE = 'NULL_VALUE';
  
  public $boolValue;
  
  public $jsonPath;
  
  public $nullValue;
  
  public $numberValue;
  
  public $stringValue;
  
  public $willContinue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setJsonPath($jsonPath)
  {
    $this->jsonPath = $jsonPath;
  }
  
  public function getJsonPath()
  {
    return $this->jsonPath;
  }
  
  public function setNullValue($nullValue)
  {
    $this->nullValue = $nullValue;
  }
  
  public function getNullValue()
  {
    return $this->nullValue;
  }
  public function setNumberValue($numberValue)
  {
    $this->numberValue = $numberValue;
  }
  public function getNumberValue()
  {
    return $this->numberValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setWillContinue($willContinue)
  {
    $this->willContinue = $willContinue;
  }
  
  public function getWillContinue()
  {
    return $this->willContinue;
  }
}


class_alias(GoogleCloudAiplatformV1PartialArg::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PartialArg');
