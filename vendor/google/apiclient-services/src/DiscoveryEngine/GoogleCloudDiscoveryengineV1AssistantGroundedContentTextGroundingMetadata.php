<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadata extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $referencesType = GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReference::class;
  protected $referencesDataType = 'array';
  protected $segmentsType = GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataSegment::class;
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


class_alias(GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadata');
