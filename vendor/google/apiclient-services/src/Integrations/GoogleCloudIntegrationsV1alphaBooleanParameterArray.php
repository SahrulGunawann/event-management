<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaBooleanParameterArray extends \Google\Collection
{
  protected $collection_key = 'booleanValues';
  
  public $booleanValues;

  
  public function setBooleanValues($booleanValues)
  {
    $this->booleanValues = $booleanValues;
  }
  
  public function getBooleanValues()
  {
    return $this->booleanValues;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaBooleanParameterArray::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaBooleanParameterArray');
