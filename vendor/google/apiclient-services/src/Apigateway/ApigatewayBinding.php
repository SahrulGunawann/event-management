<?php


namespace Google\Service\Apigateway;

class ApigatewayBinding extends \Google\Collection
{
  protected $collection_key = 'members';
  protected $conditionType = ApigatewayExpr::class;
  protected $conditionDataType = '';
  
  public $members;
  
  public $role;

  
  public function setCondition(ApigatewayExpr $condition)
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


class_alias(ApigatewayBinding::class, 'Google_Service_Apigateway_ApigatewayBinding');
