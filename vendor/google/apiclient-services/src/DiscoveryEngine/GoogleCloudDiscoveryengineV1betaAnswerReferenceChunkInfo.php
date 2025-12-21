<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfo extends \Google\Model
{
  
  public $chunk;
  
  public $content;
  protected $documentMetadataType = GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfoDocumentMetadata::class;
  protected $documentMetadataDataType = '';
  
  public $relevanceScore;

  
  public function setChunk($chunk)
  {
    $this->chunk = $chunk;
  }
  
  public function getChunk()
  {
    return $this->chunk;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDocumentMetadata(GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfoDocumentMetadata $documentMetadata)
  {
    $this->documentMetadata = $documentMetadata;
  }
  
  public function getDocumentMetadata()
  {
    return $this->documentMetadata;
  }
  
  public function setRelevanceScore($relevanceScore)
  {
    $this->relevanceScore = $relevanceScore;
  }
  
  public function getRelevanceScore()
  {
    return $this->relevanceScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerReferenceChunkInfo');
