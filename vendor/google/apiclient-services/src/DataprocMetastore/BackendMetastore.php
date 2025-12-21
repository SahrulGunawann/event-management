<?php


namespace Google\Service\DataprocMetastore;

class BackendMetastore extends \Google\Model
{
  
  public $metastoreType;
  
  public $name;

  
  public function setMetastoreType($metastoreType)
  {
    $this->metastoreType = $metastoreType;
  }
  
  public function getMetastoreType()
  {
    return $this->metastoreType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BackendMetastore::class, 'Google_Service_DataprocMetastore_BackendMetastore');
