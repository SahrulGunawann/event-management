<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListServingConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'servingConfigs';
  
  public $nextPageToken;
  protected $servingConfigsType = GoogleCloudDiscoveryengineV1betaServingConfig::class;
  protected $servingConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServingConfigs($servingConfigs)
  {
    $this->servingConfigs = $servingConfigs;
  }
  
  public function getServingConfigs()
  {
    return $this->servingConfigs;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaListServingConfigsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListServingConfigsResponse');
