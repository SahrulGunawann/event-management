<?php


namespace Google\Service\YouTube;

class LiveChatNewSponsorDetails extends \Google\Model
{
  
  public $isUpgrade;
  
  public $memberLevelName;

  
  public function setIsUpgrade($isUpgrade)
  {
    $this->isUpgrade = $isUpgrade;
  }
  
  public function getIsUpgrade()
  {
    return $this->isUpgrade;
  }
  
  public function setMemberLevelName($memberLevelName)
  {
    $this->memberLevelName = $memberLevelName;
  }
  
  public function getMemberLevelName()
  {
    return $this->memberLevelName;
  }
}


class_alias(LiveChatNewSponsorDetails::class, 'Google_Service_YouTube_LiveChatNewSponsorDetails');
