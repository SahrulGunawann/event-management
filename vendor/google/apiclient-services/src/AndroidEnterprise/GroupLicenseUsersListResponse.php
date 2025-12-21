<?php


namespace Google\Service\AndroidEnterprise;

class GroupLicenseUsersListResponse extends \Google\Collection
{
  protected $collection_key = 'user';
  protected $userType = User::class;
  protected $userDataType = 'array';

  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(GroupLicenseUsersListResponse::class, 'Google_Service_AndroidEnterprise_GroupLicenseUsersListResponse');
