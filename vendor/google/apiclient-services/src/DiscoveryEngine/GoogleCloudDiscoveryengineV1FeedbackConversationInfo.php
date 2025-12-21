<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1FeedbackConversationInfo extends \Google\Model
{
  
  public $questionIndex;
  
  public $session;

  
  public function setQuestionIndex($questionIndex)
  {
    $this->questionIndex = $questionIndex;
  }
  
  public function getQuestionIndex()
  {
    return $this->questionIndex;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(GoogleCloudDiscoveryengineV1FeedbackConversationInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1FeedbackConversationInfo');
