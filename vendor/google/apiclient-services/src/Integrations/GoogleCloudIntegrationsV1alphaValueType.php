<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaValueType extends \Google\Model
{
  protected $booleanArrayType = GoogleCloudIntegrationsV1alphaBooleanParameterArray::class;
  protected $booleanArrayDataType = '';
  
  public $booleanValue;
  protected $doubleArrayType = GoogleCloudIntegrationsV1alphaDoubleParameterArray::class;
  protected $doubleArrayDataType = '';
  
  public $doubleValue;
  protected $intArrayType = GoogleCloudIntegrationsV1alphaIntParameterArray::class;
  protected $intArrayDataType = '';
  
  public $intValue;
  
  public $jsonValue;
  protected $stringArrayType = GoogleCloudIntegrationsV1alphaStringParameterArray::class;
  protected $stringArrayDataType = '';
  
  public $stringValue;

  
  public function setBooleanArray(GoogleCloudIntegrationsV1alphaBooleanParameterArray $booleanArray)
  {
    $this->booleanArray = $booleanArray;
  }
  
  public function getBooleanArray()
  {
    return $this->booleanArray;
  }
  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDoubleArray(GoogleCloudIntegrationsV1alphaDoubleParameterArray $doubleArray)
  {
    $this->doubleArray = $doubleArray;
  }
  
  public function getDoubleArray()
  {
    return $this->doubleArray;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setIntArray(GoogleCloudIntegrationsV1alphaIntParameterArray $intArray)
  {
    $this->intArray = $intArray;
  }
  
  public function getIntArray()
  {
    return $this->intArray;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setJsonValue($jsonValue)
  {
    $this->jsonValue = $jsonValue;
  }
  
  public function getJsonValue()
  {
    return $this->jsonValue;
  }
  
  public function setStringArray(GoogleCloudIntegrationsV1alphaStringParameterArray $stringArray)
  {
    $this->stringArray = $stringArray;
  }
  
  public function getStringArray()
  {
    return $this->stringArray;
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


class_alias(GoogleCloudIntegrationsV1alphaValueType::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaValueType');
