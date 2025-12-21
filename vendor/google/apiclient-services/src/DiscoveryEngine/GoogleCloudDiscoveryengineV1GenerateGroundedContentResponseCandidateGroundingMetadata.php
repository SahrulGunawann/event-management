<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadata extends \Google\Collection
{
  protected $collection_key = 'webSearchQueries';
  protected $groundingSupportType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataGroundingSupport::class;
  protected $groundingSupportDataType = 'array';
  protected $retrievalMetadataType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataRetrievalMetadata::class;
  protected $retrievalMetadataDataType = 'array';
  protected $searchEntryPointType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataSearchEntryPoint::class;
  protected $searchEntryPointDataType = '';
  protected $supportChunksType = GoogleCloudDiscoveryengineV1FactChunk::class;
  protected $supportChunksDataType = 'array';
  
  public $webSearchQueries;

  
  public function setGroundingSupport($groundingSupport)
  {
    $this->groundingSupport = $groundingSupport;
  }
  
  public function getGroundingSupport()
  {
    return $this->groundingSupport;
  }
  
  public function setRetrievalMetadata($retrievalMetadata)
  {
    $this->retrievalMetadata = $retrievalMetadata;
  }
  
  public function getRetrievalMetadata()
  {
    return $this->retrievalMetadata;
  }
  
  public function setSearchEntryPoint(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadataSearchEntryPoint $searchEntryPoint)
  {
    $this->searchEntryPoint = $searchEntryPoint;
  }
  
  public function getSearchEntryPoint()
  {
    return $this->searchEntryPoint;
  }
  
  public function setSupportChunks($supportChunks)
  {
    $this->supportChunks = $supportChunks;
  }
  
  public function getSupportChunks()
  {
    return $this->supportChunks;
  }
  
  public function setWebSearchQueries($webSearchQueries)
  {
    $this->webSearchQueries = $webSearchQueries;
  }
  
  public function getWebSearchQueries()
  {
    return $this->webSearchQueries;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadata');
