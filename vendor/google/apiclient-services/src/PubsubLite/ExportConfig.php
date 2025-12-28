<?php


namespace Google\Service\PubsubLite;

class ExportConfig extends \Google\Model
{
  
  public const CURRENT_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const CURRENT_STATE_ACTIVE = 'ACTIVE';
  
  public const CURRENT_STATE_PAUSED = 'PAUSED';
  
  public const CURRENT_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const CURRENT_STATE_NOT_FOUND = 'NOT_FOUND';
  
  public const DESIRED_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const DESIRED_STATE_ACTIVE = 'ACTIVE';
  
  public const DESIRED_STATE_PAUSED = 'PAUSED';
  
  public const DESIRED_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const DESIRED_STATE_NOT_FOUND = 'NOT_FOUND';
  
  public $currentState;
  
  public $deadLetterTopic;
  
  public $desiredState;
  protected $pubsubConfigType = PubSubConfig::class;
  protected $pubsubConfigDataType = '';

  
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  
  public function getCurrentState()
  {
    return $this->currentState;
  }
  
  public function setDeadLetterTopic($deadLetterTopic)
  {
    $this->deadLetterTopic = $deadLetterTopic;
  }
  
  public function getDeadLetterTopic()
  {
    return $this->deadLetterTopic;
  }
  
  public function setDesiredState($desiredState)
  {
    $this->desiredState = $desiredState;
  }
  
  public function getDesiredState()
  {
    return $this->desiredState;
  }
  
  public function setPubsubConfig(PubSubConfig $pubsubConfig)
  {
    $this->pubsubConfig = $pubsubConfig;
  }
  
  public function getPubsubConfig()
  {
    return $this->pubsubConfig;
  }
}


class_alias(ExportConfig::class, 'Google_Service_PubsubLite_ExportConfig');
