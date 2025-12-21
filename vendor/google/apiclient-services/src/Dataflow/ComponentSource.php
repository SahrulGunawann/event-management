<?php


namespace Google\Service\Dataflow;

class ComponentSource extends \Google\Model
{
  
  public $name;
  
  public $originalTransformOrCollection;
  
  public $userName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalTransformOrCollection($originalTransformOrCollection)
  {
    $this->originalTransformOrCollection = $originalTransformOrCollection;
  }
  
  public function getOriginalTransformOrCollection()
  {
    return $this->originalTransformOrCollection;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(ComponentSource::class, 'Google_Service_Dataflow_ComponentSource');
