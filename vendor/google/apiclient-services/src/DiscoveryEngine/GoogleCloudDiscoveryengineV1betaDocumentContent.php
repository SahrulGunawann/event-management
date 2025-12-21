<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDocumentContent extends \Google\Model
{
  
  public $mimeType;
  
  public $rawBytes;
  
  public $uri;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setRawBytes($rawBytes)
  {
    $this->rawBytes = $rawBytes;
  }
  
  public function getRawBytes()
  {
    return $this->rawBytes;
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


class_alias(GoogleCloudDiscoveryengineV1betaDocumentContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDocumentContent');
