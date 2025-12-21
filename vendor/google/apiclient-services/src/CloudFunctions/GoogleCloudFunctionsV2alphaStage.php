<?php


namespace Google\Service\CloudFunctions;

class GoogleCloudFunctionsV2alphaStage extends \Google\Collection
{
  protected $collection_key = 'stateMessages';
  
  public $message;
  
  public $name;
  
  public $resource;
  
  public $resourceUri;
  
  public $state;
  protected $stateMessagesType = GoogleCloudFunctionsV2alphaStateMessage::class;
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


class_alias(GoogleCloudFunctionsV2alphaStage::class, 'Google_Service_CloudFunctions_GoogleCloudFunctionsV2alphaStage');
