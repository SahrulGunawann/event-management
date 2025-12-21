<?php


namespace Google\Service\DeploymentManager;

class Type extends \Google\Model
{
  
  public $id;
  
  public $insertTime;
  
  public $name;
  protected $operationType = Operation::class;
  protected $operationDataType = '';
  
  public $selfLink;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperation(Operation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(Type::class, 'Google_Service_DeploymentManager_Type');
