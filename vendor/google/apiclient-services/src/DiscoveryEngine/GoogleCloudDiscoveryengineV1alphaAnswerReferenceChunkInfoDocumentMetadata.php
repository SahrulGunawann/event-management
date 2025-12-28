<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfoDocumentMetadata extends \Google\Model
{
  
  public $document;
  
  public $pageIdentifier;
  
  public $structData;
  
  public $title;
  
  public $uri;

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setPageIdentifier($pageIdentifier)
  {
    $this->pageIdentifier = $pageIdentifier;
  }
  
  public function getPageIdentifier()
  {
    return $this->pageIdentifier;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfoDocumentMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerReferenceChunkInfoDocumentMetadata');
