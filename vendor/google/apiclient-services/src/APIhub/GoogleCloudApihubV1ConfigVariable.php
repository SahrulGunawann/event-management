<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ConfigVariable extends \Google\Model
{
  
  public $boolValue;
  protected $enumValueType = GoogleCloudApihubV1ConfigValueOption::class;
  protected $enumValueDataType = '';
  
  public $intValue;
  
  public $key;
  protected $multiIntValuesType = GoogleCloudApihubV1MultiIntValues::class;
  protected $multiIntValuesDataType = '';
  protected $multiSelectValuesType = GoogleCloudApihubV1MultiSelectValues::class;
  protected $multiSelectValuesDataType = '';
  protected $multiStringValuesType = GoogleCloudApihubV1MultiStringValues::class;
  protected $multiStringValuesDataType = '';
  protected $secretValueType = GoogleCloudApihubV1Secret::class;
  protected $secretValueDataType = '';
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setEnumValue(GoogleCloudApihubV1ConfigValueOption $enumValue)
  {
    $this->enumValue = $enumValue;
  }
  
  public function getEnumValue()
  {
    return $this->enumValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMultiIntValues(GoogleCloudApihubV1MultiIntValues $multiIntValues)
  {
    $this->multiIntValues = $multiIntValues;
  }
  
  public function getMultiIntValues()
  {
    return $this->multiIntValues;
  }
  
  public function setMultiSelectValues(GoogleCloudApihubV1MultiSelectValues $multiSelectValues)
  {
    $this->multiSelectValues = $multiSelectValues;
  }
  
  public function getMultiSelectValues()
  {
    return $this->multiSelectValues;
  }
  
  public function setMultiStringValues(GoogleCloudApihubV1MultiStringValues $multiStringValues)
  {
    $this->multiStringValues = $multiStringValues;
  }
  
  public function getMultiStringValues()
  {
    return $this->multiStringValues;
  }
  
  public function setSecretValue(GoogleCloudApihubV1Secret $secretValue)
  {
    $this->secretValue = $secretValue;
  }
  
  public function getSecretValue()
  {
    return $this->secretValue;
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


class_alias(GoogleCloudApihubV1ConfigVariable::class, 'Google_Service_APIhub_GoogleCloudApihubV1ConfigVariable');
