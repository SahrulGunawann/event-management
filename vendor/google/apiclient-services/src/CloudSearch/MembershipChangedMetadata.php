<?php


namespace Google\Service\CloudSearch;

class MembershipChangedMetadata extends \Google\Collection
{
  protected $collection_key = 'affectedMemberships';
  protected $affectedMemberProfilesType = Member::class;
  protected $affectedMemberProfilesDataType = 'array';
  protected $affectedMembersType = MemberId::class;
  protected $affectedMembersDataType = 'array';
  protected $affectedMembershipsType = AffectedMembership::class;
  protected $affectedMembershipsDataType = 'array';
  protected $initiatorDataType = '';
  protected $initiatorProfileType = User::class;
  protected $initiatorProfileDataType = '';
  
  public $initiatorType;
  
  public $type;

  
  public function setAffectedMemberProfiles($affectedMemberProfiles)
  {
    $this->affectedMemberProfiles = $affectedMemberProfiles;
  }
  
  public function getAffectedMemberProfiles()
  {
    return $this->affectedMemberProfiles;
  }
  
  public function setAffectedMembers($affectedMembers)
  {
    $this->affectedMembers = $affectedMembers;
  }
  
  public function getAffectedMembers()
  {
    return $this->affectedMembers;
  }
  
  public function setAffectedMemberships($affectedMemberships)
  {
    $this->affectedMemberships = $affectedMemberships;
  }
  
  public function getAffectedMemberships()
  {
    return $this->affectedMemberships;
  }
  
  public function setInitiator(UserId $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setInitiatorProfile(User $initiatorProfile)
  {
    $this->initiatorProfile = $initiatorProfile;
  }
  
  public function getInitiatorProfile()
  {
    return $this->initiatorProfile;
  }
  
  public function setInitiatorType($initiatorType)
  {
    $this->initiatorType = $initiatorType;
  }
  
  public function getInitiatorType()
  {
    return $this->initiatorType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(MembershipChangedMetadata::class, 'Google_Service_CloudSearch_MembershipChangedMetadata');
