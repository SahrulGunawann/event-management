<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CheckGroundingResponseFactChunk extends \Google\Model
{
  
  public $chunkText;
  
  public $source;

  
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
}


class_alias(GoogleCloudDiscoveryengineV1CheckGroundingResponseFactChunk::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CheckGroundingResponseFactChunk');
