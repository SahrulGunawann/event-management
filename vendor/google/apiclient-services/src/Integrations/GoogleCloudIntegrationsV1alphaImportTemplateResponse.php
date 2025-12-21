<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaImportTemplateResponse extends \Google\Collection
{
  protected $collection_key = 'subIntegrationVersions';
  protected $integrationVersionType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionDataType = '';
  protected $subIntegrationVersionsType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $subIntegrationVersionsDataType = 'array';

  
  public function setIntegrationVersion(GoogleCloudIntegrationsV1alphaIntegrationVersion $integrationVersion)
  {
    $this->integrationVersion = $integrationVersion;
  }
  
  public function getIntegrationVersion()
  {
    return $this->integrationVersion;
  }
  
  public function setSubIntegrationVersions($subIntegrationVersions)
  {
    $this->subIntegrationVersions = $subIntegrationVersions;
  }
  
  public function getSubIntegrationVersions()
  {
    return $this->subIntegrationVersions;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaImportTemplateResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaImportTemplateResponse');
