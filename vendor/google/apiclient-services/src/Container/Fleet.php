<?php


namespace Google\Service\Container;

class Fleet extends \Google\Model
{
  
  public const MEMBERSHIP_TYPE_MEMBERSHIP_TYPE_UNSPECIFIED = 'MEMBERSHIP_TYPE_UNSPECIFIED';
  
  public const MEMBERSHIP_TYPE_LIGHTWEIGHT = 'LIGHTWEIGHT';
  
  public $membership;
  
  public $membershipType;
  
  public $preRegistered;
  
  public $project;

  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
  
  public function setMembershipType($membershipType)
  {
    $this->membershipType = $membershipType;
  }
  
  public function getMembershipType()
  {
    return $this->membershipType;
  }
  
  public function setPreRegistered($preRegistered)
  {
    $this->preRegistered = $preRegistered;
  }
  
  public function getPreRegistered()
  {
    return $this->preRegistered;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(Fleet::class, 'Google_Service_Container_Fleet');
