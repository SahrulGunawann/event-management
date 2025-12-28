<?php


namespace Google\Service\DataManager;

class UserData extends \Google\Collection
{
  protected $collection_key = 'userIdentifiers';
  protected $userIdentifiersType = UserIdentifier::class;
  protected $userIdentifiersDataType = 'array';

  
  public function setUserIdentifiers($userIdentifiers)
  {
    $this->userIdentifiers = $userIdentifiers;
  }
  
  public function getUserIdentifiers()
  {
    return $this->userIdentifiers;
  }
}


class_alias(UserData::class, 'Google_Service_DataManager_UserData');
