<?php


namespace Google\Service\CloudKMS;

class AutokeyConfig extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_KEY_PROJECT_DELETED = 'KEY_PROJECT_DELETED';
  
  public const STATE_UNINITIALIZED = 'UNINITIALIZED';
  
  public $etag;
  
  public $keyProject;
  
  public $name;
  
  public $state;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKeyProject($keyProject)
  {
    $this->keyProject = $keyProject;
  }
  
  public function getKeyProject()
  {
    return $this->keyProject;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AutokeyConfig::class, 'Google_Service_CloudKMS_AutokeyConfig');
