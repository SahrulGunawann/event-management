<?php


namespace Google\Service\Batch;

class Container extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $blockExternalNetwork;
  
  public $commands;
  
  public $enableImageStreaming;
  
  public $entrypoint;
  
  public $imageUri;
  
  public $options;
  
  public $password;
  
  public $username;
  
  public $volumes;

  
  public function setBlockExternalNetwork($blockExternalNetwork)
  {
    $this->blockExternalNetwork = $blockExternalNetwork;
  }
  
  public function getBlockExternalNetwork()
  {
    return $this->blockExternalNetwork;
  }
  
  public function setCommands($commands)
  {
    $this->commands = $commands;
  }
  
  public function getCommands()
  {
    return $this->commands;
  }
  
  public function setEnableImageStreaming($enableImageStreaming)
  {
    $this->enableImageStreaming = $enableImageStreaming;
  }
  
  public function getEnableImageStreaming()
  {
    return $this->enableImageStreaming;
  }
  
  public function setEntrypoint($entrypoint)
  {
    $this->entrypoint = $entrypoint;
  }
  
  public function getEntrypoint()
  {
    return $this->entrypoint;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(Container::class, 'Google_Service_Batch_Container');
