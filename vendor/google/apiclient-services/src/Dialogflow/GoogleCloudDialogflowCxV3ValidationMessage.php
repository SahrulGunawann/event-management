<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ValidationMessage extends \Google\Collection
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_AGENT = 'AGENT';
  
  public const RESOURCE_TYPE_INTENT = 'INTENT';
  
  public const RESOURCE_TYPE_INTENT_TRAINING_PHRASE = 'INTENT_TRAINING_PHRASE';
  
  public const RESOURCE_TYPE_INTENT_PARAMETER = 'INTENT_PARAMETER';
  
  public const RESOURCE_TYPE_INTENTS = 'INTENTS';
  
  public const RESOURCE_TYPE_INTENT_TRAINING_PHRASES = 'INTENT_TRAINING_PHRASES';
  
  public const RESOURCE_TYPE_ENTITY_TYPE = 'ENTITY_TYPE';
  
  public const RESOURCE_TYPE_ENTITY_TYPES = 'ENTITY_TYPES';
  
  public const RESOURCE_TYPE_WEBHOOK = 'WEBHOOK';
  
  public const RESOURCE_TYPE_FLOW = 'FLOW';
  
  public const RESOURCE_TYPE_PAGE = 'PAGE';
  
  public const RESOURCE_TYPE_PAGES = 'PAGES';
  
  public const RESOURCE_TYPE_TRANSITION_ROUTE_GROUP = 'TRANSITION_ROUTE_GROUP';
  
  public const RESOURCE_TYPE_AGENT_TRANSITION_ROUTE_GROUP = 'AGENT_TRANSITION_ROUTE_GROUP';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  protected $collection_key = 'resources';
  
  public $detail;
  protected $resourceNamesType = GoogleCloudDialogflowCxV3ResourceName::class;
  protected $resourceNamesDataType = 'array';
  
  public $resourceType;
  
  public $resources;
  
  public $severity;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
  }
  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(GoogleCloudDialogflowCxV3ValidationMessage::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ValidationMessage');
