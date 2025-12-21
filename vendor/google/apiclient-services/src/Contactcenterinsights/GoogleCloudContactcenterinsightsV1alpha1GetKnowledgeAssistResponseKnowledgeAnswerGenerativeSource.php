<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSource extends \Google\Collection
{
  protected $collection_key = 'snippets';
  protected $snippetsType = GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSourceSnippet::class;
  protected $snippetsDataType = 'array';

  
  public function setSnippets($snippets)
  {
    $this->snippets = $snippets;
  }
  
  public function getSnippets()
  {
    return $this->snippets;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSource');
