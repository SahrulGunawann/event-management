<?php


namespace Google\Service\BackupforGKE;

class Namespaces extends \Google\Collection
{
  protected $collection_key = 'namespaces';
  
  public $namespaces;

  
  public function setNamespaces($namespaces)
  {
    $this->namespaces = $namespaces;
  }
  
  public function getNamespaces()
  {
    return $this->namespaces;
  }
}


class_alias(Namespaces::class, 'Google_Service_BackupforGKE_Namespaces');
