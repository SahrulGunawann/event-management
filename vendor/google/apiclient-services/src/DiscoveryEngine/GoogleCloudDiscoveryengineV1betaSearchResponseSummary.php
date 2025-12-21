<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseSummary extends \Google\Collection
{
  protected $collection_key = 'summarySkippedReasons';
  protected $safetyAttributesType = GoogleCloudDiscoveryengineV1betaSearchResponseSummarySafetyAttributes::class;
  protected $safetyAttributesDataType = '';
  
  public $summarySkippedReasons;
  
  public $summaryText;
  protected $summaryWithMetadataType = GoogleCloudDiscoveryengineV1betaSearchResponseSummarySummaryWithMetadata::class;
  protected $summaryWithMetadataDataType = '';

  
  public function setSafetyAttributes(GoogleCloudDiscoveryengineV1betaSearchResponseSummarySafetyAttributes $safetyAttributes)
  {
    $this->safetyAttributes = $safetyAttributes;
  }
  
  public function getSafetyAttributes()
  {
    return $this->safetyAttributes;
  }
  
  public function setSummarySkippedReasons($summarySkippedReasons)
  {
    $this->summarySkippedReasons = $summarySkippedReasons;
  }
  
  public function getSummarySkippedReasons()
  {
    return $this->summarySkippedReasons;
  }
  
  public function setSummaryText($summaryText)
  {
    $this->summaryText = $summaryText;
  }
  
  public function getSummaryText()
  {
    return $this->summaryText;
  }
  
  public function setSummaryWithMetadata(GoogleCloudDiscoveryengineV1betaSearchResponseSummarySummaryWithMetadata $summaryWithMetadata)
  {
    $this->summaryWithMetadata = $summaryWithMetadata;
  }
  
  public function getSummaryWithMetadata()
  {
    return $this->summaryWithMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseSummary::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseSummary');
