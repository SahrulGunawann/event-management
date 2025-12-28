<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseSummarySummaryWithMetadata extends \Google\Collection
{
  protected $collection_key = 'references';
  protected $citationMetadataType = GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitationMetadata::class;
  protected $citationMetadataDataType = '';
  protected $referencesType = GoogleCloudDiscoveryengineV1betaSearchResponseSummaryReference::class;
  protected $referencesDataType = 'array';
  
  public $summary;

  
  public function setCitationMetadata(GoogleCloudDiscoveryengineV1betaSearchResponseSummaryCitationMetadata $citationMetadata)
  {
    $this->citationMetadata = $citationMetadata;
  }
  
  public function getCitationMetadata()
  {
    return $this->citationMetadata;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseSummarySummaryWithMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseSummarySummaryWithMetadata');
