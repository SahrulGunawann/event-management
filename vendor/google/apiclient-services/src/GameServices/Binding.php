<?php


namespace Google\Service\GameServices;

class Binding extends \Google\Collection
{
  protected $collection_key = 'members';
  
  public $bindingId;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  
  public $members;
  
  public $role;

  
  public function setBindingId($bindingId)
  {
    $this->bindingId = $bindingId;
  }
  
  public function getBindingId()
  {
    return $this->bindingId;
  }
  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(Binding::class, 'Google_Service_GameServices_Binding');
