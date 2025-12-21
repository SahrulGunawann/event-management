<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponse extends \Google\Model
{
  protected $suggestedQueryType = GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseSuggestedQuery::class;
  protected $suggestedQueryDataType = '';
  protected $suggestedQueryAnswerType = GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswer::class;
  protected $suggestedQueryAnswerDataType = '';

  
  public function setSuggestedQuery(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseSuggestedQuery $suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
  
  public function setSuggestedQueryAnswer(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswer $suggestedQueryAnswer)
  {
    $this->suggestedQueryAnswer = $suggestedQueryAnswer;
  }
  
  public function getSuggestedQueryAnswer()
  {
    return $this->suggestedQueryAnswer;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponse');
