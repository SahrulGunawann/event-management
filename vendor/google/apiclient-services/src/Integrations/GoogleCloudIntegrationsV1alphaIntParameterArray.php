<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntParameterArray extends \Google\Collection
{
  protected $collection_key = 'intValues';
  
  public $intValues;

  
  public function setIntValues($intValues)
  {
    $this->intValues = $intValues;
  }
  
  public function getIntValues()
  {
    return $this->intValues;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntParameterArray::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntParameterArray');
