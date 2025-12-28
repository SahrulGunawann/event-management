<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion extends \Google\Collection
{
  protected $collection_key = 'suggestedAnswers';
  
  public $followupQuestion;
  protected $suggestedAnswersType = GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestionSuggestedAnswer::class;
  protected $suggestedAnswersDataType = 'array';

  
  public function setFollowupQuestion($followupQuestion)
  {
    $this->followupQuestion = $followupQuestion;
  }
  
  public function getFollowupQuestion()
  {
    return $this->followupQuestion;
  }
  
  public function setSuggestedAnswers($suggestedAnswers)
  {
    $this->suggestedAnswers = $suggestedAnswers;
  }
  
  public function getSuggestedAnswers()
  {
    return $this->suggestedAnswers;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchResponseFollowupQuestion');
