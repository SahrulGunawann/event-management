<?php


namespace Google\Service\Directory;

class RoleAssignment extends \Google\Model
{
  
  public const ASSIGNEE_TYPE_user = 'user';
  
  public const ASSIGNEE_TYPE_group = 'group';
  
  public $assignedTo;
  
  public $assigneeType;
  
  public $condition;
  
  public $etag;
  
  public $kind;
  
  public $orgUnitId;
  
  public $roleAssignmentId;
  
  public $roleId;
  
  public $scopeType;

  
  public function setAssignedTo($assignedTo)
  {
    $this->assignedTo = $assignedTo;
  }
  
  public function getAssignedTo()
  {
    return $this->assignedTo;
  }
  
  public function setAssigneeType($assigneeType)
  {
    $this->assigneeType = $assigneeType;
  }
  
  public function getAssigneeType()
  {
    return $this->assigneeType;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
  
  public function setRoleAssignmentId($roleAssignmentId)
  {
    $this->roleAssignmentId = $roleAssignmentId;
  }
  
  public function getRoleAssignmentId()
  {
    return $this->roleAssignmentId;
  }
  
  public function setRoleId($roleId)
  {
    $this->roleId = $roleId;
  }
  
  public function getRoleId()
  {
    return $this->roleId;
  }
  
  public function setScopeType($scopeType)
  {
    $this->scopeType = $scopeType;
  }
  
  public function getScopeType()
  {
    return $this->scopeType;
  }
}


class_alias(RoleAssignment::class, 'Google_Service_Directory_RoleAssignment');
