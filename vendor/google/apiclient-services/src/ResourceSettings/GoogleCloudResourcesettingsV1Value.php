<?php


namespace Google\Service\ResourceSettings;

class GoogleCloudResourcesettingsV1Value extends \Google\Model
{
  
  public $booleanValue;
  
  public $durationValue;
  protected $enumValueType = GoogleCloudResourcesettingsV1ValueEnumValue::class;
  protected $enumValueDataType = '';
  protected $stringMapValueType = GoogleCloudResourcesettingsV1ValueStringMap::class;
  protected $stringMapValueDataType = '';
  protected $stringSetValueType = GoogleCloudResourcesettingsV1ValueStringSet::class;
  protected $stringSetValueDataType = '';
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDurationValue($durationValue)
  {
    $this->durationValue = $durationValue;
  }
  
  public function getDurationValue()
  {
    return $this->durationValue;
  }
  
  public function setEnumValue(GoogleCloudResourcesettingsV1ValueEnumValue $enumValue)
  {
    $this->enumValue = $enumValue;
  }
  
  public function getEnumValue()
  {
    return $this->enumValue;
  }
  
  public function setStringMapValue(GoogleCloudResourcesettingsV1ValueStringMap $stringMapValue)
  {
    $this->stringMapValue = $stringMapValue;
  }
  
  public function getStringMapValue()
  {
    return $this->stringMapValue;
  }
  
  public function setStringSetValue(GoogleCloudResourcesettingsV1ValueStringSet $stringSetValue)
  {
    $this->stringSetValue = $stringSetValue;
  }
  
  public function getStringSetValue()
  {
    return $this->stringSetValue;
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


class_alias(GoogleCloudResourcesettingsV1Value::class, 'Google_Service_ResourceSettings_GoogleCloudResourcesettingsV1Value');
