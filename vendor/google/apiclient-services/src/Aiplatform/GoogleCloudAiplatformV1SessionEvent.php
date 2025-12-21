<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SessionEvent extends \Google\Model
{
  protected $actionsType = GoogleCloudAiplatformV1EventActions::class;
  protected $actionsDataType = '';
  
  public $author;
  protected $contentType = GoogleCloudAiplatformV1Content::class;
  protected $contentDataType = '';
  
  public $errorCode;
  
  public $errorMessage;
  protected $eventMetadataType = GoogleCloudAiplatformV1EventMetadata::class;
  protected $eventMetadataDataType = '';
  
  public $invocationId;
  
  public $name;
  
  public $timestamp;

  
  public function setActions(GoogleCloudAiplatformV1EventActions $actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setAuthor($author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setContent(GoogleCloudAiplatformV1Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setEventMetadata(GoogleCloudAiplatformV1EventMetadata $eventMetadata)
  {
    $this->eventMetadata = $eventMetadata;
  }
  
  public function getEventMetadata()
  {
    return $this->eventMetadata;
  }
  
  public function setInvocationId($invocationId)
  {
    $this->invocationId = $invocationId;
  }
  
  public function getInvocationId()
  {
    return $this->invocationId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(GoogleCloudAiplatformV1SessionEvent::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SessionEvent');
