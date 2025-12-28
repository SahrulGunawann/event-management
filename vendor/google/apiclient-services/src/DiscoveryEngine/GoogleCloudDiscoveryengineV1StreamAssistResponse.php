<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1StreamAssistResponse extends \Google\Collection
{
  protected $collection_key = 'invocationTools';
  protected $answerType = GoogleCloudDiscoveryengineV1AssistAnswer::class;
  protected $answerDataType = '';
  
  public $assistToken;
  
  public $invocationTools;
  protected $sessionInfoType = GoogleCloudDiscoveryengineV1StreamAssistResponseSessionInfo::class;
  protected $sessionInfoDataType = '';

  
  public function setAnswer(GoogleCloudDiscoveryengineV1AssistAnswer $answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setAssistToken($assistToken)
  {
    $this->assistToken = $assistToken;
  }
  
  public function getAssistToken()
  {
    return $this->assistToken;
  }
  
  public function setInvocationTools($invocationTools)
  {
    $this->invocationTools = $invocationTools;
  }
  
  public function getInvocationTools()
  {
    return $this->invocationTools;
  }
  
  public function setSessionInfo(GoogleCloudDiscoveryengineV1StreamAssistResponseSessionInfo $sessionInfo)
  {
    $this->sessionInfo = $sessionInfo;
  }
  
  public function getSessionInfo()
  {
    return $this->sessionInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1StreamAssistResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1StreamAssistResponse');
