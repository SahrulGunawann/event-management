<?php


namespace Google\Service\SQLAdmin;

class RotateServerCaContext extends \Google\Model
{
  
  public $kind;
  
  public $nextVersion;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextVersion($nextVersion)
  {
    $this->nextVersion = $nextVersion;
  }
  
  public function getNextVersion()
  {
    return $this->nextVersion;
  }
}


class_alias(RotateServerCaContext::class, 'Google_Service_SQLAdmin_RotateServerCaContext');
