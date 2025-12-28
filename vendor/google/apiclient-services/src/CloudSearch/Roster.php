<?php


namespace Google\Service\CloudSearch;

class Roster extends \Google\Model
{
  
  public $avatarUrl;
  protected $idType = RosterId::class;
  protected $idDataType = '';
  
  public $isMembershipVisibleToCaller;
  
  public $membershipCount;
  
  public $name;
  
  public $rosterGaiaKey;
  
  public $rosterState;
  protected $segmentedMembershipCountsType = AppsDynamiteSharedSegmentedMembershipCounts::class;
  protected $segmentedMembershipCountsDataType = '';

  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setId(RosterId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsMembershipVisibleToCaller($isMembershipVisibleToCaller)
  {
    $this->isMembershipVisibleToCaller = $isMembershipVisibleToCaller;
  }
  
  public function getIsMembershipVisibleToCaller()
  {
    return $this->isMembershipVisibleToCaller;
  }
  
  public function setMembershipCount($membershipCount)
  {
    $this->membershipCount = $membershipCount;
  }
  
  public function getMembershipCount()
  {
    return $this->membershipCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRosterGaiaKey($rosterGaiaKey)
  {
    $this->rosterGaiaKey = $rosterGaiaKey;
  }
  
  public function getRosterGaiaKey()
  {
    return $this->rosterGaiaKey;
  }
  
  public function setRosterState($rosterState)
  {
    $this->rosterState = $rosterState;
  }
  
  public function getRosterState()
  {
    return $this->rosterState;
  }
  
  public function setSegmentedMembershipCounts(AppsDynamiteSharedSegmentedMembershipCounts $segmentedMembershipCounts)
  {
    $this->segmentedMembershipCounts = $segmentedMembershipCounts;
  }
  
  public function getSegmentedMembershipCounts()
  {
    return $this->segmentedMembershipCounts;
  }
}


class_alias(Roster::class, 'Google_Service_CloudSearch_Roster');
