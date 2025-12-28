<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ChunkChunkMetadata extends \Google\Collection
{
  protected $collection_key = 'previousChunks';
  protected $nextChunksType = GoogleCloudDiscoveryengineV1Chunk::class;
  protected $nextChunksDataType = 'array';
  protected $previousChunksType = GoogleCloudDiscoveryengineV1Chunk::class;
  protected $previousChunksDataType = 'array';

  
  public function setNextChunks($nextChunks)
  {
    $this->nextChunks = $nextChunks;
  }
  
  public function getNextChunks()
  {
    return $this->nextChunks;
  }
  
  public function setPreviousChunks($previousChunks)
  {
    $this->previousChunks = $previousChunks;
  }
  
  public function getPreviousChunks()
  {
    return $this->previousChunks;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ChunkChunkMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ChunkChunkMetadata');
