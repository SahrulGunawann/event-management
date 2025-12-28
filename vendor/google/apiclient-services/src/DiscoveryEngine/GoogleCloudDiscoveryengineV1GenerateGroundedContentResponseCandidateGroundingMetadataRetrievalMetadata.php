<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataRetrievalMetadata extends \Google\Model
{
  protected $dynamicRetrievalMetadataType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataDynamicRetrievalMetadata::class;
  protected $dynamicRetrievalMetadataDataType = '';
  
  public $source;

  
  public function setDynamicRetrievalMetadata(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataDynamicRetrievalMetadata $dynamicRetrievalMetadata)
  {
    $this->dynamicRetrievalMetadata = $dynamicRetrievalMetadata;
  }
  
  public function getDynamicRetrievalMetadata()
  {
    return $this->dynamicRetrievalMetadata;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataRetrievalMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataRetrievalMetadata');
