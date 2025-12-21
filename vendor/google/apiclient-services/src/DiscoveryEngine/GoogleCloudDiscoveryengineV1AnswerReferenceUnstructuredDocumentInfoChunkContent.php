<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerReferenceUnstructuredDocumentInfoChunkContent extends \Google\Model
{
  
  public $content;
  
  public $pageIdentifier;
  
  public $relevanceScore;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setPageIdentifier($pageIdentifier)
  {
    $this->pageIdentifier = $pageIdentifier;
  }
  
  public function getPageIdentifier()
  {
    return $this->pageIdentifier;
  }
  
  public function setRelevanceScore($relevanceScore)
  {
    $this->relevanceScore = $relevanceScore;
  }
  
  public function getRelevanceScore()
  {
    return $this->relevanceScore;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerReferenceUnstructuredDocumentInfoChunkContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerReferenceUnstructuredDocumentInfoChunkContent');
