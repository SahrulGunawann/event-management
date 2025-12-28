<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ConversationMessage extends \Google\Model
{
  
  public $createTime;
  protected $replyType = GoogleCloudDiscoveryengineV1Reply::class;
  protected $replyDataType = '';
  protected $userInputType = GoogleCloudDiscoveryengineV1TextInput::class;
  protected $userInputDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setReply(GoogleCloudDiscoveryengineV1Reply $reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
  
  public function setUserInput(GoogleCloudDiscoveryengineV1TextInput $userInput)
  {
    $this->userInput = $userInput;
  }
  
  public function getUserInput()
  {
    return $this->userInput;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ConversationMessage::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ConversationMessage');
