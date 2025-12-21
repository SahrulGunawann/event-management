<?php


namespace Google\Service\WorkloadManager;

class InvalidRule extends \Google\Model
{
  
  public $displayName;
  
  public $gcsUri;
  
  public $name;
  
  public $valiadtionError;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValiadtionError($valiadtionError)
  {
    $this->valiadtionError = $valiadtionError;
  }
  
  public function getValiadtionError()
  {
    return $this->valiadtionError;
  }
}


class_alias(InvalidRule::class, 'Google_Service_WorkloadManager_InvalidRule');
