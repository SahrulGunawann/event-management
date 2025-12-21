<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTriggerConfigVariables extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTriggerConfigVariables::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTriggerConfigVariables');
