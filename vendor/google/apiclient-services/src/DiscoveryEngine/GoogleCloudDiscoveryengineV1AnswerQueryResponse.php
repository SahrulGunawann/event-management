<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryResponse extends \Google\Model
{
  protected $answerType = GoogleCloudDiscoveryengineV1Answer::class;
  protected $answerDataType = '';
  
  public $answerQueryToken;
  protected $sessionType = GoogleCloudDiscoveryengineV1Session::class;
  protected $sessionDataType = '';

  
  public function setAnswer(GoogleCloudDiscoveryengineV1Answer $answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setAnswerQueryToken($answerQueryToken)
  {
    $this->answerQueryToken = $answerQueryToken;
  }
  
  public function getAnswerQueryToken()
  {
    return $this->answerQueryToken;
  }
  
  public function setSession(GoogleCloudDiscoveryengineV1Session $session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryResponse');
