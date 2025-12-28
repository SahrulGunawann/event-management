<?php


namespace Google\Service\YouTube;

class LiveChatMemberMilestoneChatDetails extends \Google\Model
{
  
  public $memberLevelName;
  
  public $memberMonth;
  
  public $userComment;

  
  public function setMemberLevelName($memberLevelName)
  {
    $this->memberLevelName = $memberLevelName;
  }
  
  public function getMemberLevelName()
  {
    return $this->memberLevelName;
  }
  
  public function setMemberMonth($memberMonth)
  {
    $this->memberMonth = $memberMonth;
  }
  
  public function getMemberMonth()
  {
    return $this->memberMonth;
  }
  
  public function setUserComment($userComment)
  {
    $this->userComment = $userComment;
  }
  
  public function getUserComment()
  {
    return $this->userComment;
  }
}


class_alias(LiveChatMemberMilestoneChatDetails::class, 'Google_Service_YouTube_LiveChatMemberMilestoneChatDetails');
