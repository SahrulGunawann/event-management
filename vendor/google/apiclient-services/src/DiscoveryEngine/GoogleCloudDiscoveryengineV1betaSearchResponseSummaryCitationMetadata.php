<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitationMetadata extends \Google\Collection
{
  protected $collection_key = 'citations';
  protected $citationsType = GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitation::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitationMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitationMetadata');
