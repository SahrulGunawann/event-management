<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfo extends \Google\Collection
{
  protected $collection_key = 'extractiveSegments';
  
  public $document;
  protected $documentContextsType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoDocumentContext::class;
  protected $documentContextsDataType = 'array';
  protected $extractiveAnswersType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoExtractiveAnswer::class;
  protected $extractiveAnswersDataType = 'array';
  protected $extractiveSegmentsType = GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoExtractiveSegment::class;
  protected $extractiveSegmentsDataType = 'array';
  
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
  
  public function setDocumentContexts($documentContexts)
  {
    $this->documentContexts = $documentContexts;
  }
  
  public function getDocumentContexts()
  {
    return $this->documentContexts;
  }
  
  public function setExtractiveAnswers($extractiveAnswers)
  {
    $this->extractiveAnswers = $extractiveAnswers;
  }
  
  public function getExtractiveAnswers()
  {
    return $this->extractiveAnswers;
  }
  
  public function setExtractiveSegments($extractiveSegments)
  {
    $this->extractiveSegments = $extractiveSegments;
  }
  
  public function getExtractiveSegments()
  {
    return $this->extractiveSegments;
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


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfo');
