<?php


namespace Google\Service\Iam;

class GoogleIamV1BindingDelta extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ADD = 'ADD';
  
  public const ACTION_REMOVE = 'REMOVE';
  
  public $action;
  protected $conditionType = GoogleTypeExpr::class;
  protected $conditionDataType = '';
  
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
  
  public function setCondition(GoogleTypeExpr $condition)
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


class_alias(GoogleIamV1BindingDelta::class, 'Google_Service_Iam_GoogleIamV1BindingDelta');
