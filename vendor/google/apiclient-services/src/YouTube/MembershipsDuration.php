<?php


namespace Google\Service\YouTube;

class MembershipsDuration extends \Google\Model
{
  
  public $memberSince;
  
  public $memberTotalDurationMonths;

  
  public function setMemberSince($memberSince)
  {
    $this->memberSince = $memberSince;
  }
  
  public function getMemberSince()
  {
    return $this->memberSince;
  }
  
  public function setMemberTotalDurationMonths($memberTotalDurationMonths)
  {
    $this->memberTotalDurationMonths = $memberTotalDurationMonths;
  }
  
  public function getMemberTotalDurationMonths()
  {
    return $this->memberTotalDurationMonths;
  }
}


class_alias(MembershipsDuration::class, 'Google_Service_YouTube_MembershipsDuration');
