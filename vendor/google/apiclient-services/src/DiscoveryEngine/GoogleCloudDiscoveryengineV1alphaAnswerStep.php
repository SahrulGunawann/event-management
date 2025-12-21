<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAnswerStep extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudDiscoveryengineV1alphaAnswerStepAction::class;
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


class_alias(GoogleCloudDiscoveryengineV1alphaAnswerStep::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAnswerStep');
