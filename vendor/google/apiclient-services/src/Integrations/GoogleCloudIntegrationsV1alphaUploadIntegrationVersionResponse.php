<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUploadIntegrationVersionResponse extends \Google\Model
{
  protected $integrationVersionType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionDataType = '';

  
  public function setIntegrationVersion(GoogleCloudIntegrationsV1alphaIntegrationVersion $integrationVersion)
  {
    $this->integrationVersion = $integrationVersion;
  }
  
  public function getIntegrationVersion()
  {
    return $this->integrationVersion;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUploadIntegrationVersionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUploadIntegrationVersionResponse');
