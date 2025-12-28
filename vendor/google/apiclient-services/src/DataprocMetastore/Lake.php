<?php


namespace Google\Service\DataprocMetastore;

class Lake extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Lake::class, 'Google_Service_DataprocMetastore_Lake');
