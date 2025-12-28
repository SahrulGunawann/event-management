<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSession extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  protected $collection_key = 'turns';
  
  public $displayName;
  
  public $endTime;
  
  public $isPinned;
  
  public $labels;
  
  public $name;
  
  public $startTime;
  
  public $state;
  protected $turnsType = GoogleCloudDiscoveryengineV1alphaSessionTurn::class;
  protected $turnsDataType = 'array';
  
  public $userPseudoId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setIsPinned($isPinned)
  {
    $this->isPinned = $isPinned;
  }
  
  public function getIsPinned()
  {
    return $this->isPinned;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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


class_alias(GoogleCloudDiscoveryengineV1alphaSession::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSession');
