<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseSummaryCitationMetadata extends \Google\Collection
{
  protected $collection_key = 'citations';
  protected $citationsType = GoogleCloudDiscoveryengineV1SearchResponseSummaryCitation::class;
  protected $citationsDataType = 'array';

  
  public function setCitations($citations)
  {
    $this->citations = $citations;
  }
  
  public function getCitations()
  {
    return $this->citations;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseSummaryCitationMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseSummaryCitationMetadata');
