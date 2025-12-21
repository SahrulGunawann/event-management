<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Reply extends \Google\Model
{
  protected $summaryType = GoogleCloudDiscoveryengineV1SearchResponseSummary::class;
  protected $summaryDataType = '';

  
  public function setSummary(GoogleCloudDiscoveryengineV1SearchResponseSummary $summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Reply::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Reply');
