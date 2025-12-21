<?php


namespace Google\Service\Batch;

class AgentContainer extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $commands;
  
  public $entrypoint;
  
  public $imageUri;
  
  public $options;
  
  public $volumes;

  
  public function setCommands($commands)
  {
    $this->commands = $commands;
  }
  
  public function getCommands()
  {
    return $this->commands;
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
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(AgentContainer::class, 'Google_Service_Batch_AgentContainer');
