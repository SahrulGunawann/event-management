<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaDoubleParameterArray extends \Google\Collection
{
  protected $collection_key = 'doubleValues';
  
  public $doubleValues;

  public function setDoubleValues($doubleValues)
  {
    $this->doubleValues = $doubleValues;
  }
  public function getDoubleValues()
  {
    return $this->doubleValues;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaDoubleParameterArray::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaDoubleParameterArray');
