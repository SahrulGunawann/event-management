<?php


namespace Google\Service\ServiceConsumerManagement;

class Aspect extends \Google\Model
{
  
  public $kind;
  
  public $spec;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(Aspect::class, 'Google_Service_ServiceConsumerManagement_Aspect');
