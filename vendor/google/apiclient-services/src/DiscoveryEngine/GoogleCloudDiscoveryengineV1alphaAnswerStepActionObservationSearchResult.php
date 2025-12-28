<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResult extends \Google\Collection
{
  protected $collection_key = 'snippetInfo';
  protected $chunkInfoType = GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResultChunkInfo::class;
  protected $chunkInfoDataType = 'array';
  
  public $document;
  protected $snippetInfoType = GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResultSnippetInfo::class;
  protected $snippetInfoDataType = 'array';
  
  public $structData;
  
  public $title;
  
  public $uri;

  
  public function setChunkInfo($chunkInfo)
  {
    $this->chunkInfo = $chunkInfo;
  }
  
  public function getChunkInfo()
  {
    return $this->chunkInfo;
  }
  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setSnippetInfo($snippetInfo)
  {
    $this->snippetInfo = $snippetInfo;
  }
  
  public function getSnippetInfo()
  {
    return $this->snippetInfo;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerStepActionObservationSearchResult');
