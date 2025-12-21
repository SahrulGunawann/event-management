<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponse extends \Google\Model
{
  protected $suggestedQueryType = GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseSuggestedQuery::class;
  protected $suggestedQueryDataType = '';
  protected $suggestedQueryAnswerType = GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswer::class;
  protected $suggestedQueryAnswerDataType = '';

  
  public function setSuggestedQuery(GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseSuggestedQuery $suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
  
  public function setSuggestedQueryAnswer(GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponseKnowledgeAnswer $suggestedQueryAnswer)
  {
    $this->suggestedQueryAnswer = $suggestedQueryAnswer;
  }
  
  public function getSuggestedQueryAnswer()
  {
    return $this->suggestedQueryAnswer;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1GetKnowledgeAssistResponse');
