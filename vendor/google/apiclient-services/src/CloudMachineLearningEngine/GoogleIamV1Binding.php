<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1Binding extends \Google\Collection
{
  protected $collection_key = 'members';
  protected $conditionType = GoogleTypeExpr::class;
  protected $conditionDataType = '';
  
  public $members;
  
  public $role;

  
  public function setCondition(GoogleTypeExpr $condition)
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


class_alias(GoogleIamV1Binding::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1Binding');
