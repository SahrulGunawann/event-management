<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteFrontendMember extends \Google\Model
{
  protected $rosterType = AppsDynamiteFrontendRoster::class;
  protected $rosterDataType = '';
  protected $userType = AppsDynamiteFrontendUser::class;
  protected $userDataType = '';

  
  public function setRoster(AppsDynamiteFrontendRoster $roster)
  {
    $this->roster = $roster;
  }
  
  public function getRoster()
  {
    return $this->roster;
  }
  
  public function setUser(AppsDynamiteFrontendUser $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(AppsDynamiteFrontendMember::class, 'Google_Service_CloudSearch_AppsDynamiteFrontendMember');
