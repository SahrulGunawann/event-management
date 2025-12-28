<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1FactChunk extends \Google\Model
{
  
  public $chunkText;
  
  public $domain;
  
  public $index;
  
  public $source;
  
  public $sourceMetadata;
  
  public $title;
  
  public $uri;

  
  public function setChunkText($chunkText)
  {
    $this->chunkText = $chunkText;
  }
  
  public function getChunkText()
  {
    return $this->chunkText;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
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
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1FactChunk::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1FactChunk');
