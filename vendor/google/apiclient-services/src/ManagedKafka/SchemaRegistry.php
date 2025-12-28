<?php


namespace Google\Service\ManagedKafka;

class SchemaRegistry extends \Google\Collection
{
  protected $collection_key = 'contexts';
  
  public $contexts;
  
  public $name;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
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


class_alias(SchemaRegistry::class, 'Google_Service_ManagedKafka_SchemaRegistry');
