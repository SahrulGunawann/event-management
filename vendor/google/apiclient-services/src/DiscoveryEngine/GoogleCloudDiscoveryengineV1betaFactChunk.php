<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaFactChunk extends \Google\Model
{
  
  public $chunkText;
  
  public $source;
  
  public $sourceMetadata;

  
  public function setChunkText($chunkText)
  {
    $this->chunkText = $chunkText;
  }
  
  public function getChunkText()
  {
    return $this->chunkText;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourceMetadata($sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaFactChunk::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaFactChunk');
