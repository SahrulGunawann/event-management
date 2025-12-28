<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseConnectionStrings extends \Google\Collection
{
  protected $collection_key = 'profiles';
  protected $allConnectionStringsType = AllConnectionStrings::class;
  protected $allConnectionStringsDataType = '';
  
  public $dedicated;
  
  public $high;
  
  public $low;
  
  public $medium;
  protected $profilesType = DatabaseConnectionStringProfile::class;
  protected $profilesDataType = 'array';

  
  public function setAllConnectionStrings(AllConnectionStrings $allConnectionStrings)
  {
    $this->allConnectionStrings = $allConnectionStrings;
  }
  
  public function getAllConnectionStrings()
  {
    return $this->allConnectionStrings;
  }
  
  public function setDedicated($dedicated)
  {
    $this->dedicated = $dedicated;
  }
  
  public function getDedicated()
  {
    return $this->dedicated;
  }
  
  public function setHigh($high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setLow($low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setProfiles($profiles)
  {
    $this->profiles = $profiles;
  }
  
  public function getProfiles()
  {
    return $this->profiles;
  }
}


class_alias(AutonomousDatabaseConnectionStrings::class, 'Google_Service_OracleDatabase_AutonomousDatabaseConnectionStrings');
