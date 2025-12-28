<?php


namespace Google\Service\WorkspaceEvents;

class Message extends \Google\Collection
{
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_ROLE_USER = 'ROLE_USER';
  
  public const ROLE_ROLE_AGENT = 'ROLE_AGENT';
  protected $collection_key = 'extensions';
  protected $contentType = Part::class;
  protected $contentDataType = 'array';
  
  public $contextId;
  
  public $extensions;
  
  public $messageId;
  
  public $metadata;
  
  public $role;
  
  public $taskId;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setTaskId($taskId)
  {
    $this->taskId = $taskId;
  }
  
  public function getTaskId()
  {
    return $this->taskId;
  }
}


class_alias(Message::class, 'Google_Service_WorkspaceEvents_Message');
