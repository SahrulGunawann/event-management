<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSession extends \Google\Collection
{
  protected $collection_key = 'turns';
  
  public $endTime;
  
  public $name;
  
  public $startTime;
  
  public $state;
  protected $turnsType = GoogleCloudDiscoveryengineV1betaSessionTurn::class;
  protected $turnsDataType = 'array';
  
  public $userPseudoId;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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
  
  public function setTurns($turns)
  {
    $this->turns = $turns;
  }
  
  public function getTurns()
  {
    return $this->turns;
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


class_alias(GoogleCloudDiscoveryengineV1betaSession::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSession');
