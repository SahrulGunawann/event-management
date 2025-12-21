<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListDiscoveryConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'discoveryConfigs';
  protected $discoveryConfigsType = GooglePrivacyDlpV2DiscoveryConfig::class;
  protected $discoveryConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDiscoveryConfigs($discoveryConfigs)
  {
    $this->discoveryConfigs = $discoveryConfigs;
  }
  
  public function getDiscoveryConfigs()
  {
    return $this->discoveryConfigs;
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


class_alias(GooglePrivacyDlpV2ListDiscoveryConfigsResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListDiscoveryConfigsResponse');
