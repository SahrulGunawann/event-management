<?php


namespace Google\Service\HangoutsChat;

class MembershipCount extends \Google\Model
{
  
  public $joinedDirectHumanUserCount;
  
  public $joinedGroupCount;

  
  public function setJoinedDirectHumanUserCount($joinedDirectHumanUserCount)
  {
    $this->joinedDirectHumanUserCount = $joinedDirectHumanUserCount;
  }
  
  public function getJoinedDirectHumanUserCount()
  {
    return $this->joinedDirectHumanUserCount;
  }
  
  public function setJoinedGroupCount($joinedGroupCount)
  {
    $this->joinedGroupCount = $joinedGroupCount;
  }
  
  public function getJoinedGroupCount()
  {
    return $this->joinedGroupCount;
  }
}


class_alias(MembershipCount::class, 'Google_Service_HangoutsChat_MembershipCount');
