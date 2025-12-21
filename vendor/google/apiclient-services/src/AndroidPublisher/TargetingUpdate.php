<?php


namespace Google\Service\AndroidPublisher;

class TargetingUpdate extends \Google\Model
{
  protected $allUsersType = AllUsers::class;
  protected $allUsersDataType = '';
  protected $androidSdksType = AndroidSdks::class;
  protected $androidSdksDataType = '';
  protected $regionsType = Regions::class;
  protected $regionsDataType = '';

  
  public function setAllUsers(AllUsers $allUsers)
  {
    $this->allUsers = $allUsers;
  }
  
  public function getAllUsers()
  {
    return $this->allUsers;
  }
  
  public function setAndroidSdks(AndroidSdks $androidSdks)
  {
    $this->androidSdks = $androidSdks;
  }
  
  public function getAndroidSdks()
  {
    return $this->androidSdks;
  }
  
  public function setRegions(Regions $regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(TargetingUpdate::class, 'Google_Service_AndroidPublisher_TargetingUpdate');
