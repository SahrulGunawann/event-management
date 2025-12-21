<?php


namespace Google\Service\DisplayVideo;

class AssignedUserRole extends \Google\Model
{
  
  public const USER_ROLE_USER_ROLE_UNSPECIFIED = 'USER_ROLE_UNSPECIFIED';
  
  public const USER_ROLE_ADMIN = 'ADMIN';
  
  public const USER_ROLE_ADMIN_PARTNER_CLIENT = 'ADMIN_PARTNER_CLIENT';
  
  public const USER_ROLE_STANDARD = 'STANDARD';
  
  public const USER_ROLE_STANDARD_PLANNER = 'STANDARD_PLANNER';
  
  public const USER_ROLE_STANDARD_PLANNER_LIMITED = 'STANDARD_PLANNER_LIMITED';
  
  public const USER_ROLE_STANDARD_PARTNER_CLIENT = 'STANDARD_PARTNER_CLIENT';
  
  public const USER_ROLE_READ_ONLY = 'READ_ONLY';
  
  public const USER_ROLE_REPORTING_ONLY = 'REPORTING_ONLY';
  
  public const USER_ROLE_LIMITED_REPORTING_ONLY = 'LIMITED_REPORTING_ONLY';
  
  public const USER_ROLE_CREATIVE = 'CREATIVE';
  
  public const USER_ROLE_CREATIVE_ADMIN = 'CREATIVE_ADMIN';
  
  public $advertiserId;
  
  public $assignedUserRoleId;
  
  public $partnerId;
  
  public $userRole;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAssignedUserRoleId($assignedUserRoleId)
  {
    $this->assignedUserRoleId = $assignedUserRoleId;
  }
  
  public function getAssignedUserRoleId()
  {
    return $this->assignedUserRoleId;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
  
  public function setUserRole($userRole)
  {
    $this->userRole = $userRole;
  }
  
  public function getUserRole()
  {
    return $this->userRole;
  }
}


class_alias(AssignedUserRole::class, 'Google_Service_DisplayVideo_AssignedUserRole');
