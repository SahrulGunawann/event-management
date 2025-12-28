<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaStringParameterArray extends \Google\Collection
{
  protected $collection_key = 'stringValues';
  
  public $stringValues;

  
  public function setStringValues($stringValues)
  {
    $this->stringValues = $stringValues;
  }
  
  public function getStringValues()
  {
    return $this->stringValues;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaStringParameterArray::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaStringParameterArray');
