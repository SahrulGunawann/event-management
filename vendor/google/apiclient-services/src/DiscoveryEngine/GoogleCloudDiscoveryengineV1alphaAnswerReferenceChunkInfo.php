<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfo extends \Google\Collection
{
  protected $collection_key = 'blobAttachmentIndexes';
  
  public $blobAttachmentIndexes;
  
  public $chunk;
  
  public $content;
  protected $documentMetadataType = GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfoDocumentMetadata::class;
  protected $documentMetadataDataType = '';
  
  public $relevanceScore;

  
  public function setBlobAttachmentIndexes($blobAttachmentIndexes)
  {
    $this->blobAttachmentIndexes = $blobAttachmentIndexes;
  }
  
  public function getBlobAttachmentIndexes()
  {
    return $this->blobAttachmentIndexes;
  }
  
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
  
  public function setDocumentMetadata(GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfoDocumentMetadata $documentMetadata)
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfo');
