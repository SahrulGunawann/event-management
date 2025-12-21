<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaConversation extends \Google\Collection
{
  protected $collection_key = 'messages';
  
  public $endTime;
  protected $messagesType = GoogleCloudDiscoveryengineV1betaConversationMessage::class;
  protected $messagesDataType = 'array';
  
  public $name;
  
  public $startTime;
  
  public $state;
  
  public $userPseudoId;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUserPseudoId($userPseudoId)
  {
    $this->userPseudoId = $userPseudoId;
  }
  
  public function getUserPseudoId()
  {
    return $this->userPseudoId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaConversation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaConversation');
