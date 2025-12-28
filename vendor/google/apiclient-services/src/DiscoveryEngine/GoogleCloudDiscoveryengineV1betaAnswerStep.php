<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaAnswerStep extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudDiscoveryengineV1betaAnswerStepAction::class;
  protected $actionsDataType = 'array';
  
  public $description;
  
  public $state;
  
  public $thought;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setThought($thought)
  {
    $this->thought = $thought;
  }
  
  public function getThought()
  {
    return $this->thought;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaAnswerStep::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaAnswerStep');
