<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidate extends \Google\Model
{
  protected $contentType = GoogleCloudDiscoveryengineV1GroundedGenerationContent::class;
  protected $contentDataType = '';
  protected $groundingMetadataType = GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadata::class;
  protected $groundingMetadataDataType = '';
  
  public $groundingScore;
  
  public $index;

  
  public function setContent(GoogleCloudDiscoveryengineV1GroundedGenerationContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGroundingMetadata(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidateGroundingMetadata $groundingMetadata)
  {
    $this->groundingMetadata = $groundingMetadata;
  }
  
  public function getGroundingMetadata()
  {
    return $this->groundingMetadata;
  }
  
  public function setGroundingScore($groundingScore)
  {
    $this->groundingScore = $groundingScore;
  }
  
  public function getGroundingScore()
  {
    return $this->groundingScore;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
}


class_alias(GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidate::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1GenerateGroundedContentResponseCandidate');
