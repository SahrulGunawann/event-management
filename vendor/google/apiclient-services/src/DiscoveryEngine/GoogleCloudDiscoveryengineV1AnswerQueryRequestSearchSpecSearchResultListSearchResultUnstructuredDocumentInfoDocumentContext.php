<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoDocumentContext extends \Google\Model
{
  
  public $content;
  
  public $pageIdentifier;

  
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
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoDocumentContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestSearchSpecSearchResultListSearchResultUnstructuredDocumentInfoDocumentContext');
