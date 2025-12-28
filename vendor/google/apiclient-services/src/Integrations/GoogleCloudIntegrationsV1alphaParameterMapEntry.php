<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaParameterMapEntry extends \Google\Model
{
  protected $keyType = GoogleCloudIntegrationsV1alphaParameterMapField::class;
  protected $keyDataType = '';
  protected $valueType = GoogleCloudIntegrationsV1alphaParameterMapField::class;
  protected $valueDataType = '';

  
  public function setKey(GoogleCloudIntegrationsV1alphaParameterMapField $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(GoogleCloudIntegrationsV1alphaParameterMapField $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaParameterMapEntry::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaParameterMapEntry');
