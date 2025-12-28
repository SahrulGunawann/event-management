<?php


namespace Google\Service\Genomics;

class Action extends \Google\Collection
{
  protected $collection_key = 'mounts';
  
  public $commands;
  protected $credentialsType = Secret::class;
  protected $credentialsDataType = '';
  protected $encryptedEnvironmentType = Secret::class;
  protected $encryptedEnvironmentDataType = '';
  
  public $entrypoint;
  
  public $environment;
  
  public $flags;
  
  public $imageUri;
  
  public $labels;
  protected $mountsType = Mount::class;
  protected $mountsDataType = 'array';
  
  public $name;
  
  public $pidNamespace;
  
  public $portMappings;
  
  public $timeout;

  
  public function setCommands($commands)
  {
    $this->commands = $commands;
  }
  
  public function getCommands()
  {
    return $this->commands;
  }
  
  public function setCredentials(Secret $credentials)
  {
    $this->credentials = $credentials;
  }
  
  public function getCredentials()
  {
    return $this->credentials;
  }
  
  public function setEncryptedEnvironment(Secret $encryptedEnvironment)
  {
    $this->encryptedEnvironment = $encryptedEnvironment;
  }
  
  public function getEncryptedEnvironment()
  {
    return $this->encryptedEnvironment;
  }
  
  public function setEntrypoint($entrypoint)
  {
    $this->entrypoint = $entrypoint;
  }
  
  public function getEntrypoint()
  {
    return $this->entrypoint;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setFlags($flags)
  {
    $this->flags = $flags;
  }
  
  public function getFlags()
  {
    return $this->flags;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMounts($mounts)
  {
    $this->mounts = $mounts;
  }
  
  public function getMounts()
  {
    return $this->mounts;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPidNamespace($pidNamespace)
  {
    $this->pidNamespace = $pidNamespace;
  }
  
  public function getPidNamespace()
  {
    return $this->pidNamespace;
  }
  
  public function setPortMappings($portMappings)
  {
    $this->portMappings = $portMappings;
  }
  
  public function getPortMappings()
  {
    return $this->portMappings;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(Action::class, 'Google_Service_Genomics_Action');
