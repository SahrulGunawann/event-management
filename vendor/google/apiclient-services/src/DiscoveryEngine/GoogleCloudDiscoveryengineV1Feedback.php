<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Feedback extends \Google\Collection
{
  protected $collection_key = 'reasons';
  
  public $comment;
  protected $conversationInfoType = GoogleCloudDiscoveryengineV1FeedbackConversationInfo::class;
  protected $conversationInfoDataType = '';
  
  public $feedbackType;
  
  public $llmModelVersion;
  
  public $reasons;

  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setConversationInfo(GoogleCloudDiscoveryengineV1FeedbackConversationInfo $conversationInfo)
  {
    $this->conversationInfo = $conversationInfo;
  }
  
  public function getConversationInfo()
  {
    return $this->conversationInfo;
  }
  
  public function setFeedbackType($feedbackType)
  {
    $this->feedbackType = $feedbackType;
  }
  
  public function getFeedbackType()
  {
    return $this->feedbackType;
  }
  
  public function setLlmModelVersion($llmModelVersion)
  {
    $this->llmModelVersion = $llmModelVersion;
  }
  
  public function getLlmModelVersion()
  {
    return $this->llmModelVersion;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Feedback::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Feedback');
