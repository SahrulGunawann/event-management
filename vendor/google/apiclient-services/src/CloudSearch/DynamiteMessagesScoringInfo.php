<?php


namespace Google\Service\CloudSearch;

class DynamiteMessagesScoringInfo extends \Google\Model
{
  
  public $commonContactCount;
  public $commonCountToContactListCountRatio;
  public $commonCountToMembershipCountRatio;
  
  public $creatorGaiaId;
  
  public $creatorInSearcherContactList;
  public $crowdingMultiplier;
  
  public $dasContactCount;
  public $finalScore;
  public $freshnessScore;
  public $joinedSpaceAffinityScore;
  public $lastReadTimestampAgeInDays;
  public $messageAgeInDays;
  public $messageSenderAffinityScore;
  
  public $spaceId;
  
  public $spaceMembershipCount;
  public $topicalityScore;
  public $unjoinedSpaceAffinityScore;

  
  public function setCommonContactCount($commonContactCount)
  {
    $this->commonContactCount = $commonContactCount;
  }
  
  public function getCommonContactCount()
  {
    return $this->commonContactCount;
  }
  public function setCommonCountToContactListCountRatio($commonCountToContactListCountRatio)
  {
    $this->commonCountToContactListCountRatio = $commonCountToContactListCountRatio;
  }
  public function getCommonCountToContactListCountRatio()
  {
    return $this->commonCountToContactListCountRatio;
  }
  public function setCommonCountToMembershipCountRatio($commonCountToMembershipCountRatio)
  {
    $this->commonCountToMembershipCountRatio = $commonCountToMembershipCountRatio;
  }
  public function getCommonCountToMembershipCountRatio()
  {
    return $this->commonCountToMembershipCountRatio;
  }
  
  public function setCreatorGaiaId($creatorGaiaId)
  {
    $this->creatorGaiaId = $creatorGaiaId;
  }
  
  public function getCreatorGaiaId()
  {
    return $this->creatorGaiaId;
  }
  
  public function setCreatorInSearcherContactList($creatorInSearcherContactList)
  {
    $this->creatorInSearcherContactList = $creatorInSearcherContactList;
  }
  
  public function getCreatorInSearcherContactList()
  {
    return $this->creatorInSearcherContactList;
  }
  public function setCrowdingMultiplier($crowdingMultiplier)
  {
    $this->crowdingMultiplier = $crowdingMultiplier;
  }
  public function getCrowdingMultiplier()
  {
    return $this->crowdingMultiplier;
  }
  
  public function setDasContactCount($dasContactCount)
  {
    $this->dasContactCount = $dasContactCount;
  }
  
  public function getDasContactCount()
  {
    return $this->dasContactCount;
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
  public function setJoinedSpaceAffinityScore($joinedSpaceAffinityScore)
  {
    $this->joinedSpaceAffinityScore = $joinedSpaceAffinityScore;
  }
  public function getJoinedSpaceAffinityScore()
  {
    return $this->joinedSpaceAffinityScore;
  }
  public function setLastReadTimestampAgeInDays($lastReadTimestampAgeInDays)
  {
    $this->lastReadTimestampAgeInDays = $lastReadTimestampAgeInDays;
  }
  public function getLastReadTimestampAgeInDays()
  {
    return $this->lastReadTimestampAgeInDays;
  }
  public function setMessageAgeInDays($messageAgeInDays)
  {
    $this->messageAgeInDays = $messageAgeInDays;
  }
  public function getMessageAgeInDays()
  {
    return $this->messageAgeInDays;
  }
  public function setMessageSenderAffinityScore($messageSenderAffinityScore)
  {
    $this->messageSenderAffinityScore = $messageSenderAffinityScore;
  }
  public function getMessageSenderAffinityScore()
  {
    return $this->messageSenderAffinityScore;
  }
  
  public function setSpaceId($spaceId)
  {
    $this->spaceId = $spaceId;
  }
  
  public function getSpaceId()
  {
    return $this->spaceId;
  }
  
  public function setSpaceMembershipCount($spaceMembershipCount)
  {
    $this->spaceMembershipCount = $spaceMembershipCount;
  }
  
  public function getSpaceMembershipCount()
  {
    return $this->spaceMembershipCount;
  }
  public function setTopicalityScore($topicalityScore)
  {
    $this->topicalityScore = $topicalityScore;
  }
  public function getTopicalityScore()
  {
    return $this->topicalityScore;
  }
  public function setUnjoinedSpaceAffinityScore($unjoinedSpaceAffinityScore)
  {
    $this->unjoinedSpaceAffinityScore = $unjoinedSpaceAffinityScore;
  }
  public function getUnjoinedSpaceAffinityScore()
  {
    return $this->unjoinedSpaceAffinityScore;
  }
}


class_alias(DynamiteMessagesScoringInfo::class, 'Google_Service_CloudSearch_DynamiteMessagesScoringInfo');
