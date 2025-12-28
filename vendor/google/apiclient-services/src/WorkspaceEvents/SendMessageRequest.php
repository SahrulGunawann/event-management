<?php


namespace Google\Service\WorkspaceEvents;

class SendMessageRequest extends \Google\Model
{
  protected $configurationType = SendMessageConfiguration::class;
  protected $configurationDataType = '';
  protected $messageType = Message::class;
  protected $messageDataType = '';
  
  public $metadata;

  
  public function setConfiguration(SendMessageConfiguration $configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(SendMessageRequest::class, 'Google_Service_WorkspaceEvents_SendMessageRequest');
