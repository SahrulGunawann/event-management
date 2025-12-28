<?php


namespace Google\Service\ServiceConsumerManagement;

class Endpoint extends \Google\Collection
{
  protected $collection_key = 'aliases';
  
  public $aliases;
  
  public $allowCors;
  
  public $name;
  
  public $target;

  
  public function setAliases($aliases)
  {
    $this->aliases = $aliases;
  }
  
  public function getAliases()
  {
    return $this->aliases;
  }
  
  public function setAllowCors($allowCors)
  {
    $this->allowCors = $allowCors;
  }
  
  public function getAllowCors()
  {
    return $this->allowCors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(Endpoint::class, 'Google_Service_ServiceConsumerManagement_Endpoint');
