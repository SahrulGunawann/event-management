<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceGoogleSearchSource extends \Google\Model
{
  protected $dynamicRetrievalConfigType = GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestDynamicRetrievalConfiguration::class;
  protected $dynamicRetrievalConfigDataType = '';

  
  public function setDynamicRetrievalConfig(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestDynamicRetrievalConfiguration $dynamicRetrievalConfig)
  {
    $this->dynamicRetrievalConfig = $dynamicRetrievalConfig;
  }
  
  public function getDynamicRetrievalConfig()
  {
    return $this->dynamicRetrievalConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceGoogleSearchSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentRequestGroundingSourceGoogleSearchSource');
