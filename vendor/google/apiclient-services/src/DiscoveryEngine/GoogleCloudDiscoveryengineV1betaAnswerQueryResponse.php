<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerQueryResponse extends \Google\Model
{
  protected $answerType = GoogleCloudDiscoveryengineV1betaAnswer::class;
  protected $answerDataType = '';
  protected $sessionType = GoogleCloudDiscoveryengineV1betaSession::class;
  protected $sessionDataType = '';

  
  public function setAnswer(GoogleCloudDiscoveryengineV1betaAnswer $answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setSession(GoogleCloudDiscoveryengineV1betaSession $session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerQueryResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerQueryResponse');
