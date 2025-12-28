<?php


namespace Google\Service\RealTimeBidding;

class UserList extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_OPEN = 'OPEN';
  
  public const STATUS_CLOSED = 'CLOSED';
  
  public $description;
  
  public $displayName;
  
  public $membershipDurationDays;
  
  public $name;
  
  public $status;
  protected $urlRestrictionType = UrlRestriction::class;
  protected $urlRestrictionDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMembershipDurationDays($membershipDurationDays)
  {
    $this->membershipDurationDays = $membershipDurationDays;
  }
  
  public function getMembershipDurationDays()
  {
    return $this->membershipDurationDays;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUrlRestriction(UrlRestriction $urlRestriction)
  {
    $this->urlRestriction = $urlRestriction;
  }
  
  public function getUrlRestriction()
  {
    return $this->urlRestriction;
  }
}


class_alias(UserList::class, 'Google_Service_RealTimeBidding_UserList');
