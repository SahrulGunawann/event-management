<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResult extends \Google\Model
{
  protected $additionalFilterType = GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResultAdditionalFilter::class;
  protected $additionalFilterDataType = '';
  protected $followupQuestionType = GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion::class;
  protected $followupQuestionDataType = '';

  
  public function setAdditionalFilter(GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResultAdditionalFilter $additionalFilter)
  {
    $this->additionalFilter = $additionalFilter;
  }
  
  public function getAdditionalFilter()
  {
    return $this->additionalFilter;
  }
  
  public function setFollowupQuestion(GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion $followupQuestion)
  {
    $this->followupQuestion = $followupQuestion;
  }
  
  public function getFollowupQuestion()
  {
    return $this->followupQuestion;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResult');
