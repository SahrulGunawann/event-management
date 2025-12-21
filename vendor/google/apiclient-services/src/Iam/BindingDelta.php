<?php


namespace Google\Service\Iam;

class BindingDelta extends \Google\Model
{
  
  public $action;
  protected $conditionType = Expr::class;
  protected $conditionDataType = '';
  public $condition;
  
  public $member;
  
  public $role;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCondition(Expr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setMember($member)
  {
    $this->member = $member;
  }
  
  public function getMember()
  {
    return $this->member;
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


class_alias(BindingDelta::class, 'Google_Service_Iam_BindingDelta');
