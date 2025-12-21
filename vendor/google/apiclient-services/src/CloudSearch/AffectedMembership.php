<?php


namespace Google\Service\CloudSearch;

class AffectedMembership extends \Google\Model
{
  protected $affectedMemberType = MemberId::class;
  protected $affectedMemberDataType = '';
  
  public $priorMembershipRole;
  
  public $priorMembershipState;
  
  public $targetMembershipRole;

  
  public function setAffectedMember(MemberId $affectedMember)
  {
    $this->affectedMember = $affectedMember;
  }
  
  public function getAffectedMember()
  {
    return $this->affectedMember;
  }
  
  public function setPriorMembershipRole($priorMembershipRole)
  {
    $this->priorMembershipRole = $priorMembershipRole;
  }
  
  public function getPriorMembershipRole()
  {
    return $this->priorMembershipRole;
  }
  
  public function setPriorMembershipState($priorMembershipState)
  {
    $this->priorMembershipState = $priorMembershipState;
  }
  
  public function getPriorMembershipState()
  {
    return $this->priorMembershipState;
  }
  
  public function setTargetMembershipRole($targetMembershipRole)
  {
    $this->targetMembershipRole = $targetMembershipRole;
  }
  
  public function getTargetMembershipRole()
  {
    return $this->targetMembershipRole;
  }
}


class_alias(AffectedMembership::class, 'Google_Service_CloudSearch_AffectedMembership');
