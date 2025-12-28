<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1IntegrationConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GoogleCloudApigeeV1IntegrationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1IntegrationConfig');
