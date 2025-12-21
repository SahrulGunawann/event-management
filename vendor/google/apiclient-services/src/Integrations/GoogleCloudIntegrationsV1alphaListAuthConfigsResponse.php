<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListAuthConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'authConfigs';
  protected $authConfigsType = GoogleCloudIntegrationsV1alphaAuthConfig::class;
  protected $authConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthConfigs($authConfigs)
  {
    $this->authConfigs = $authConfigs;
  }
  
  public function getAuthConfigs()
  {
    return $this->authConfigs;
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


class_alias(GoogleCloudIntegrationsV1alphaListAuthConfigsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListAuthConfigsResponse');
