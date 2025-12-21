<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadata extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $referencesType = GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataReference::class;
  protected $referencesDataType = 'array';
  protected $segmentsType = GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataSegment::class;
  protected $segmentsDataType = 'array';

  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadata');
