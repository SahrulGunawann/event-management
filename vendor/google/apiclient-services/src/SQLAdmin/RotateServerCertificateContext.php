<?php


namespace Google\Service\SQLAdmin;

class RotateServerCertificateContext extends \Google\Model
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


class_alias(RotateServerCertificateContext::class, 'Google_Service_SQLAdmin_RotateServerCertificateContext');
