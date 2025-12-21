<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfo extends \Google\Collection
{
  protected $collection_key = 'chunkContents';
  protected $chunkContentsType = GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfoChunkContent::class;
  protected $chunkContentsDataType = 'array';
  
  public $document;
  
  public $structData;
  
  public $title;
  
  public $uri;

  
  public function setChunkContents($chunkContents)
  {
    $this->chunkContents = $chunkContents;
  }
  
  public function getChunkContents()
  {
    return $this->chunkContents;
  }
  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerReferenceUnstructuredDocumentInfo');
