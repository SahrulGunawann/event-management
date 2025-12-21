<?php


namespace Google\Service\CloudSearch;

class DynamiteSpacesScoringInfo extends \Google\Model
{
  public $affinityScore;
  public $commonContactCountAffinityScore;
  public $contactsIntersectionCount;
  public $finalScore;
  public $freshnessScore;
  public $joinedSpacesAffinityScore;
  
  public $lastMessagePostedTimestampSecs;
  
  public $lastReadTimestampSecs;
  public $memberCountScore;
  public $memberMetadataCount;
  public $messageScore;
  
  public $numAucContacts;
  public $smallContactListAffinityScore;
  public $smallUnjoinedSpacesAffinityScore;
  public $spaceAgeInDays;
  
  public $spaceCreationTimestampSecs;
  public $topicalityScore;

  public function setAffinityScore($affinityScore)
  {
    $this->affinityScore = $affinityScore;
  }
  public function getAffinityScore()
  {
    return $this->affinityScore;
  }
  public function setCommonContactCountAffinityScore($commonContactCountAffinityScore)
  {
    $this->commonContactCountAffinityScore = $commonContactCountAffinityScore;
  }
  public function getCommonContactCountAffinityScore()
  {
    return $this->commonContactCountAffinityScore;
  }
  public function setContactsIntersectionCount($contactsIntersectionCount)
  {
    $this->contactsIntersectionCount = $contactsIntersectionCount;
  }
  public function getContactsIntersectionCount()
  {
    return $this->contactsIntersectionCount;
  }
  public function setFinalScore($finalScore)
  {
    $this->finalScore = $finalScore;
  }
  public function getFinalScore()
  {
    return $this->finalScore;
  }
  public function setFreshnessScore($freshnessScore)
  {
    $this->freshnessScore = $freshnessScore;
  }
  public function getFreshnessScore()
  {
    return $this->freshnessScore;
  }
  public function setJoinedSpacesAffinityScore($joinedSpacesAffinityScore)
  {
    $this->joinedSpacesAffinityScore = $joinedSpacesAffinityScore;
  }
  public function getJoinedSpacesAffinityScore()
  {
    return $this->joinedSpacesAffinityScore;
  }
  
  public function setLastMessagePostedTimestampSecs($lastMessagePostedTimestampSecs)
  {
    $this->lastMessagePostedTimestampSecs = $lastMessagePostedTimestampSecs;
  }
  
  public function getLastMessagePostedTimestampSecs()
  {
    return $this->lastMessagePostedTimestampSecs;
  }
  
  public function setLastReadTimestampSecs($lastReadTimestampSecs)
  {
    $this->lastReadTimestampSecs = $lastReadTimestampSecs;
  }
  
  public function getLastReadTimestampSecs()
  {
    return $this->lastReadTimestampSecs;
  }
  public function setMemberCountScore($memberCountScore)
  {
    $this->memberCountScore = $memberCountScore;
  }
  public function getMemberCountScore()
  {
    return $this->memberCountScore;
  }
  public function setMemberMetadataCount($memberMetadataCount)
  {
    $this->memberMetadataCount = $memberMetadataCount;
  }
  public function getMemberMetadataCount()
  {
    return $this->memberMetadataCount;
  }
  public function setMessageScore($messageScore)
  {
    $this->messageScore = $messageScore;
  }
  public function getMessageScore()
  {
    return $this->messageScore;
  }
  
  public function setNumAucContacts($numAucContacts)
  {
    $this->numAucContacts = $numAucContacts;
  }
  
  public function getNumAucContacts()
  {
    return $this->numAucContacts;
  }
  public function setSmallContactListAffinityScore($smallContactListAffinityScore)
  {
    $this->smallContactListAffinityScore = $smallContactListAffinityScore;
  }
  public function getSmallContactListAffinityScore()
  {
    return $this->smallContactListAffinityScore;
  }
  public function setSmallUnjoinedSpacesAffinityScore($smallUnjoinedSpacesAffinityScore)
  {
    $this->smallUnjoinedSpacesAffinityScore = $smallUnjoinedSpacesAffinityScore;
  }
  public function getSmallUnjoinedSpacesAffinityScore()
  {
    return $this->smallUnjoinedSpacesAffinityScore;
  }
  public function setSpaceAgeInDays($spaceAgeInDays)
  {
    $this->spaceAgeInDays = $spaceAgeInDays;
  }
  public function getSpaceAgeInDays()
  {
    return $this->spaceAgeInDays;
  }
  
  public function setSpaceCreationTimestampSecs($spaceCreationTimestampSecs)
  {
    $this->spaceCreationTimestampSecs = $spaceCreationTimestampSecs;
  }
  
  public function getSpaceCreationTimestampSecs()
  {
    return $this->spaceCreationTimestampSecs;
  }
  public function setTopicalityScore($topicalityScore)
  {
    $this->topicalityScore = $topicalityScore;
  }
  public function getTopicalityScore()
  {
    return $this->topicalityScore;
  }
}


class_alias(DynamiteSpacesScoringInfo::class, 'Google_Service_CloudSearch_DynamiteSpacesScoringInfo');
