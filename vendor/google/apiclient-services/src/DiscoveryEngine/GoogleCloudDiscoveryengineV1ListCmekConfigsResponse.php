<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListCmekConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'cmekConfigs';
  protected $cmekConfigsType = GoogleCloudDiscoveryengineV1CmekConfig::class;
  protected $cmekConfigsDataType = 'array';

  
  public function setCmekConfigs($cmekConfigs)
  {
    $this->cmekConfigs = $cmekConfigs;
  }
  
  public function getCmekConfigs()
  {
    return $this->cmekConfigs;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListCmekConfigsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListCmekConfigsResponse');
