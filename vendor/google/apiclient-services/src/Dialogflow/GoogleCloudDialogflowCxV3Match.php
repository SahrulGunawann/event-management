<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Match extends \Google\Model
{
  
  public const MATCH_TYPE_MATCH_TYPE_UNSPECIFIED = 'MATCH_TYPE_UNSPECIFIED';
  
  public const MATCH_TYPE_INTENT = 'INTENT';
  
  public const MATCH_TYPE_DIRECT_INTENT = 'DIRECT_INTENT';
  
  public const MATCH_TYPE_PARAMETER_FILLING = 'PARAMETER_FILLING';
  
  public const MATCH_TYPE_NO_MATCH = 'NO_MATCH';
  
  public const MATCH_TYPE_NO_INPUT = 'NO_INPUT';
  
  public const MATCH_TYPE_EVENT = 'EVENT';
  
  public const MATCH_TYPE_KNOWLEDGE_CONNECTOR = 'KNOWLEDGE_CONNECTOR';
  
  public const MATCH_TYPE_PLAYBOOK = 'PLAYBOOK';
  
  public $confidence;
  
  public $event;
  protected $intentType = GoogleCloudDialogflowCxV3Intent::class;
  protected $intentDataType = '';
  
  public $matchType;
  
  public $parameters;
  
  public $resolvedInput;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setIntent(GoogleCloudDialogflowCxV3Intent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setResolvedInput($resolvedInput)
  {
    $this->resolvedInput = $resolvedInput;
  }
  
  public function getResolvedInput()
  {
    return $this->resolvedInput;
  }
}


class_alias(GoogleCloudDialogflowCxV3Match::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Match');
