<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListIntegrationTemplateVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'integrationTemplateVersions';
  protected $integrationTemplateVersionsType = GoogleCloudIntegrationsV1alphaIntegrationTemplateVersion::class;
  protected $integrationTemplateVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIntegrationTemplateVersions($integrationTemplateVersions)
  {
    $this->integrationTemplateVersions = $integrationTemplateVersions;
  }
  
  public function getIntegrationTemplateVersions()
  {
    return $this->integrationTemplateVersions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListIntegrationTemplateVersionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListIntegrationTemplateVersionsResponse');
