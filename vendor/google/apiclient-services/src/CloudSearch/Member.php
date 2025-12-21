<?php


namespace Google\Service\CloudSearch;

class Member extends \Google\Model
{
  protected $rosterType = Roster::class;
  protected $rosterDataType = '';
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setRoster(Roster $roster)
  {
    $this->roster = $roster;
  }
  
  public function getRoster()
  {
    return $this->roster;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(Member::class, 'Google_Service_CloudSearch_Member');
