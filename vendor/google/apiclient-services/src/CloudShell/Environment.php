<?php


namespace Google\Service\CloudShell;

class Environment extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'publicKeys';
  
  public $dockerImage;
  
  public $id;
  
  public $name;
  
  public $publicKeys;
  
  public $sshHost;
  
  public $sshPort;
  
  public $sshUsername;
  
  public $state;
  
  public $webHost;

  
  public function setDockerImage($dockerImage)
  {
    $this->dockerImage = $dockerImage;
  }
  
  public function getDockerImage()
  {
    return $this->dockerImage;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublicKeys($publicKeys)
  {
    $this->publicKeys = $publicKeys;
  }
  
  public function getPublicKeys()
  {
    return $this->publicKeys;
  }
  
  public function setSshHost($sshHost)
  {
    $this->sshHost = $sshHost;
  }
  
  public function getSshHost()
  {
    return $this->sshHost;
  }
  
  public function setSshPort($sshPort)
  {
    $this->sshPort = $sshPort;
  }
  
  public function getSshPort()
  {
    return $this->sshPort;
  }
  
  public function setSshUsername($sshUsername)
  {
    $this->sshUsername = $sshUsername;
  }
  
  public function getSshUsername()
  {
    return $this->sshUsername;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setWebHost($webHost)
  {
    $this->webHost = $webHost;
  }
  
  public function getWebHost()
  {
    return $this->webHost;
  }
}


class_alias(Environment::class, 'Google_Service_CloudShell_Environment');
