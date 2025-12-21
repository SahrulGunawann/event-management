<?php


namespace Google\Service\CloudDebugger;

class Variable extends \Google\Collection
{
  protected $collection_key = 'members';
  protected $membersType = Variable::class;
  protected $membersDataType = 'array';
  
  public $name;
  protected $statusType = StatusMessage::class;
  protected $statusDataType = '';
  
  public $type;
  
  public $value;
  
  public $varTableIndex;

  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus(StatusMessage $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVarTableIndex($varTableIndex)
  {
    $this->varTableIndex = $varTableIndex;
  }
  
  public function getVarTableIndex()
  {
    return $this->varTableIndex;
  }
}


class_alias(Variable::class, 'Google_Service_CloudDebugger_Variable');
