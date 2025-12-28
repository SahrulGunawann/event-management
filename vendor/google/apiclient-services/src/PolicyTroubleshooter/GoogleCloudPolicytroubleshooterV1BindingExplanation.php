<?php


namespace Google\Service\PolicyTroubleshooter;

class GoogleCloudPolicytroubleshooterV1BindingExplanation extends \Google\Model
{
  
  public const ACCESS_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_GRANTED = 'GRANTED';
  
  public const ACCESS_NOT_GRANTED = 'NOT_GRANTED';
  
  public const ACCESS_UNKNOWN_CONDITIONAL = 'UNKNOWN_CONDITIONAL';
  
  public const ACCESS_UNKNOWN_INFO_DENIED = 'UNKNOWN_INFO_DENIED';
  
  public const RELEVANCE_HEURISTIC_RELEVANCE_UNSPECIFIED = 'HEURISTIC_RELEVANCE_UNSPECIFIED';
  
  public const RELEVANCE_NORMAL = 'NORMAL';
  
  public const RELEVANCE_HIGH = 'HIGH';
  
  public const ROLE_PERMISSION_ROLE_PERMISSION_UNSPECIFIED = 'ROLE_PERMISSION_UNSPECIFIED';
  
  public const ROLE_PERMISSION_ROLE_PERMISSION_INCLUDED = 'ROLE_PERMISSION_INCLUDED';
  
  public const ROLE_PERMISSION_ROLE_PERMISSION_NOT_INCLUDED = 'ROLE_PERMISSION_NOT_INCLUDED';
  
  public const ROLE_PERMISSION_ROLE_PERMISSION_UNKNOWN_INFO_DENIED = 'ROLE_PERMISSION_UNKNOWN_INFO_DENIED';
  
  public const ROLE_PERMISSION_RELEVANCE_HEURISTIC_RELEVANCE_UNSPECIFIED = 'HEURISTIC_RELEVANCE_UNSPECIFIED';
  
  public const ROLE_PERMISSION_RELEVANCE_NORMAL = 'NORMAL';
  
  public const ROLE_PERMISSION_RELEVANCE_HIGH = 'HIGH';
  
  public $access;
  protected $conditionType = GoogleTypeExpr::class;
  protected $conditionDataType = '';
  protected $membershipsType = GoogleCloudPolicytroubleshooterV1BindingExplanationAnnotatedMembership::class;
  protected $membershipsDataType = 'map';
  
  public $relevance;
  
  public $role;
  
  public $rolePermission;
  
  public $rolePermissionRelevance;

  
  public function setAccess($access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setCondition(GoogleTypeExpr $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setMemberships($memberships)
  {
    $this->memberships = $memberships;
  }
  
  public function getMemberships()
  {
    return $this->memberships;
  }
  
  public function setRelevance($relevance)
  {
    $this->relevance = $relevance;
  }
  
  public function getRelevance()
  {
    return $this->relevance;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setRolePermission($rolePermission)
  {
    $this->rolePermission = $rolePermission;
  }
  
  public function getRolePermission()
  {
    return $this->rolePermission;
  }
  
  public function setRolePermissionRelevance($rolePermissionRelevance)
  {
    $this->rolePermissionRelevance = $rolePermissionRelevance;
  }
  
  public function getRolePermissionRelevance()
  {
    return $this->rolePermissionRelevance;
  }
}


class_alias(GoogleCloudPolicytroubleshooterV1BindingExplanation::class, 'Google_Service_PolicyTroubleshooter_GoogleCloudPolicytroubleshooterV1BindingExplanation');
