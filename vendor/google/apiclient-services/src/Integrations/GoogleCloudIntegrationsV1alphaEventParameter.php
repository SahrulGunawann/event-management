<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaEventParameter extends \Google\Model
{
  
  public $key;
  
  public $masked;
  protected $valueType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $valueDataType = '';

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMasked($masked)
  {
    $this->masked = $masked;
  }
  
  public function getMasked()
  {
    return $this->masked;
  }
  
  public function setValue(GoogleCloudIntegrationsV1alphaValueType $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaEventParameter::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaEventParameter');
