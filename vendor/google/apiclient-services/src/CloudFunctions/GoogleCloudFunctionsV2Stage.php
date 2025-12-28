<?php


namespace Google\Service\CloudFunctions;

class GoogleCloudFunctionsV2Stage extends \Google\Collection
{
  
  public const NAME_NAME_UNSPECIFIED = 'NAME_UNSPECIFIED';
  
  public const NAME_ARTIFACT_REGISTRY = 'ARTIFACT_REGISTRY';
  
  public const NAME_BUILD = 'BUILD';
  
  public const NAME_SERVICE = 'SERVICE';
  
  public const NAME_TRIGGER = 'TRIGGER';
  
  public const NAME_SERVICE_ROLLBACK = 'SERVICE_ROLLBACK';
  
  public const NAME_TRIGGER_ROLLBACK = 'TRIGGER_ROLLBACK';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_COMPLETE = 'COMPLETE';
  protected $collection_key = 'stateMessages';
  
  public $message;
  
  public $name;
  
  public $resource;
  
  public $resourceUri;
  
  public $state;
  protected $stateMessagesType = GoogleCloudFunctionsV2StateMessage::class;
  protected $stateMessagesDataType = 'array';

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessages($stateMessages)
  {
    $this->stateMessages = $stateMessages;
  }
  
  public function getStateMessages()
  {
    return $this->stateMessages;
  }
}


class_alias(GoogleCloudFunctionsV2Stage::class, 'Google_Service_CloudFunctions_GoogleCloudFunctionsV2Stage');
