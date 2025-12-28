<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListIntegrationVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'integrationVersions';
  protected $integrationVersionsType = GoogleCloudIntegrationsV1alphaIntegrationVersion::class;
  protected $integrationVersionsDataType = 'array';
  
  public $nextPageToken;
  
  public $noPermission;

  
  public function setIntegrationVersions($integrationVersions)
  {
    $this->integrationVersions = $integrationVersions;
  }
  
  public function getIntegrationVersions()
  {
    return $this->integrationVersions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNoPermission($noPermission)
  {
    $this->noPermission = $noPermission;
  }
  
  public function getNoPermission()
  {
    return $this->noPermission;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListIntegrationVersionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListIntegrationVersionsResponse');
