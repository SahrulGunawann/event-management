<?php


namespace Google\Service\GKEHub;

class TypeMeta extends \Google\Model
{
  
  public $apiVersion;
  
  public $kind;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(TypeMeta::class, 'Google_Service_GKEHub_TypeMeta');
