<?php


namespace Google\Service\AndroidPublisher;

class Targeting extends \Google\Model
{
  protected $allUsersType = AllUsers::class;
  protected $allUsersDataType = '';
  protected $androidSdksType = AndroidSdks::class;
  protected $androidSdksDataType = '';
  protected $regionsType = Regions::class;
  protected $regionsDataType = '';
  protected $versionListType = AppVersionList::class;
  protected $versionListDataType = '';
  protected $versionRangeType = AppVersionRange::class;
  protected $versionRangeDataType = '';

  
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
  
  public function setVersionList(AppVersionList $versionList)
  {
    $this->versionList = $versionList;
  }
  
  public function getVersionList()
  {
    return $this->versionList;
  }
  
  public function setVersionRange(AppVersionRange $versionRange)
  {
    $this->versionRange = $versionRange;
  }
  
  public function getVersionRange()
  {
    return $this->versionRange;
  }
}


class_alias(Targeting::class, 'Google_Service_AndroidPublisher_Targeting');
