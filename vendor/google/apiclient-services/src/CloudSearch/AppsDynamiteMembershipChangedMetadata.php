<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMembershipChangedMetadata extends \Google\Collection
{
  protected $collection_key = 'affectedMemberships';
  protected $affectedMemberProfilesType = AppsDynamiteFrontendMember::class;
  protected $affectedMemberProfilesDataType = 'array';
  protected $affectedMembersType = AppsDynamiteMemberId::class;
  protected $affectedMembersDataType = 'array';
  protected $affectedMembershipsType = AppsDynamiteMembershipChangedMetadataAffectedMembership::class;
  protected $affectedMembershipsDataType = 'array';
  protected $initiatorType = AppsDynamiteUserId::class;
  protected $initiatorDataType = '';
  protected $initiatorProfileType = AppsDynamiteFrontendUser::class;
  protected $initiatorProfileDataType = '';
  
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
  
  public function setInitiator(AppsDynamiteUserId $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setInitiatorProfile(AppsDynamiteFrontendUser $initiatorProfile)
  {
    $this->initiatorProfile = $initiatorProfile;
  }
  
  public function getInitiatorProfile()
  {
    return $this->initiatorProfile;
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


class_alias(AppsDynamiteMembershipChangedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteMembershipChangedMetadata');
