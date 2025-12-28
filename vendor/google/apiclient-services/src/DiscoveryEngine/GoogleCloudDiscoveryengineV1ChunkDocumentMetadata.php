<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ChunkDocumentMetadata extends \Google\Model
{
  
  public $mimeType;
  
  public $structData;
  
  public $title;
  
  public $uri;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setStructData($structData)
  {
    $this->structData = $structData;
  }
  
  public function getStructData()
  {
    return $this->structData;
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


class_alias(GoogleCloudDiscoveryengineV1ChunkDocumentMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ChunkDocumentMetadata');
