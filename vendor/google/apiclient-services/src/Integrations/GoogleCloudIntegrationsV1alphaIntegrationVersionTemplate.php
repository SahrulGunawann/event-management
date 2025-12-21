<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate extends \Google\Model
{
  protected $integrationVersionType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionDataType = '';
  
  public $key;

  
  public function setIntegrationVersion(GoogleCloudIntegrationsV1alphaIntegrationVersion $integrationVersion)
  {
    $this->integrationVersion = $integrationVersion;
  }
  
  public function getIntegrationVersion()
  {
    return $this->integrationVersion;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate');
