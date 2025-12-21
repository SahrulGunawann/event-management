<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CheckGroundingResponseCheckGroundingFactChunk extends \Google\Model
{
  
  public $chunkText;

  
  public function setChunkText($chunkText)
  {
    $this->chunkText = $chunkText;
  }
  
  public function getChunkText()
  {
    return $this->chunkText;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CheckGroundingResponseCheckGroundingFactChunk::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CheckGroundingResponseCheckGroundingFactChunk');
