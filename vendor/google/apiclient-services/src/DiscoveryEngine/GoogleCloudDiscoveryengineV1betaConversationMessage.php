<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaConversationMessage extends \Google\Model
{
  
  public $createTime;
  protected $replyType = GoogleCloudDiscoveryengineV1betaReply::class;
  protected $replyDataType = '';
  protected $userInputType = GoogleCloudDiscoveryengineV1betaTextInput::class;
  protected $userInputDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setReply(GoogleCloudDiscoveryengineV1betaReply $reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
  
  public function setUserInput(GoogleCloudDiscoveryengineV1betaTextInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaConversationMessage::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaConversationMessage');
