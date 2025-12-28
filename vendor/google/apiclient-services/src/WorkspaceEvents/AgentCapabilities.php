<?php


namespace Google\Service\WorkspaceEvents;

class AgentCapabilities extends \Google\Collection
{
  protected $collection_key = 'extensions';
  protected $extensionsType = AgentExtension::class;
  protected $extensionsDataType = 'array';
  
  public $pushNotifications;
  
  public $streaming;

  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setPushNotifications($pushNotifications)
  {
    $this->pushNotifications = $pushNotifications;
  }
  
  public function getPushNotifications()
  {
    return $this->pushNotifications;
  }
  
  public function setStreaming($streaming)
  {
    $this->streaming = $streaming;
  }
  
  public function getStreaming()
  {
    return $this->streaming;
  }
}


class_alias(AgentCapabilities::class, 'Google_Service_WorkspaceEvents_AgentCapabilities');
