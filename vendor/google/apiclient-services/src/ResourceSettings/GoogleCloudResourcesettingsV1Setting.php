<?php


namespace Google\Service\ResourceSettings;

class GoogleCloudResourcesettingsV1Setting extends \Google\Model
{
  protected $effectiveValueType = GoogleCloudResourcesettingsV1Value::class;
  protected $effectiveValueDataType = '';
  
  public $etag;
  protected $localValueType = GoogleCloudResourcesettingsV1Value::class;
  protected $localValueDataType = '';
  protected $metadataType = GoogleCloudResourcesettingsV1SettingMetadata::class;
  protected $metadataDataType = '';
  
  public $name;

  
  public function setEffectiveValue(GoogleCloudResourcesettingsV1Value $effectiveValue)
  {
    $this->effectiveValue = $effectiveValue;
  }
  
  public function getEffectiveValue()
  {
    return $this->effectiveValue;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLocalValue(GoogleCloudResourcesettingsV1Value $localValue)
  {
    $this->localValue = $localValue;
  }
  
  public function getLocalValue()
  {
    return $this->localValue;
  }
  
  public function setMetadata(GoogleCloudResourcesettingsV1SettingMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudResourcesettingsV1Setting::class, 'Google_Service_ResourceSettings_GoogleCloudResourcesettingsV1Setting');
