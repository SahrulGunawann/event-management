<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestConversationalSearchSpec extends \Google\Model
{
  
  public $conversationId;
  
  public $followupConversationRequested;
  protected $userAnswerType = GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswer::class;
  protected $userAnswerDataType = '';

  
  public function setConversationId($conversationId)
  {
    $this->conversationId = $conversationId;
  }
  
  public function getConversationId()
  {
    return $this->conversationId;
  }
  
  public function setFollowupConversationRequested($followupConversationRequested)
  {
    $this->followupConversationRequested = $followupConversationRequested;
  }
  
  public function getFollowupConversationRequested()
  {
    return $this->followupConversationRequested;
  }
  
  public function setUserAnswer(GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswer $userAnswer)
  {
    $this->userAnswer = $userAnswer;
  }
  
  public function getUserAnswer()
  {
    return $this->userAnswer;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestConversationalSearchSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestConversationalSearchSpec');
