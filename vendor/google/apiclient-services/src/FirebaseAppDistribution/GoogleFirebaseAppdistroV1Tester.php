<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1Tester extends \Google\Collection
{
  protected $collection_key = 'groups';
  
  public $displayName;
  
  public $groups;
  
  public $lastActivityTime;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
  }
  
  public function setLastActivityTime($lastActivityTime)
  {
    $this->lastActivityTime = $lastActivityTime;
  }
  
  public function getLastActivityTime()
  {
    return $this->lastActivityTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleFirebaseAppdistroV1Tester::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1Tester');
