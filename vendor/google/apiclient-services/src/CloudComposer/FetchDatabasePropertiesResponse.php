<?php


namespace Google\Service\CloudComposer;

class FetchDatabasePropertiesResponse extends \Google\Model
{
  
  public $isFailoverReplicaAvailable;
  
  public $primaryGceZone;
  
  public $secondaryGceZone;

  
  public function setIsFailoverReplicaAvailable($isFailoverReplicaAvailable)
  {
    $this->isFailoverReplicaAvailable = $isFailoverReplicaAvailable;
  }
  
  public function getIsFailoverReplicaAvailable()
  {
    return $this->isFailoverReplicaAvailable;
  }
  
  public function setPrimaryGceZone($primaryGceZone)
  {
    $this->primaryGceZone = $primaryGceZone;
  }
  
  public function getPrimaryGceZone()
  {
    return $this->primaryGceZone;
  }
  
  public function setSecondaryGceZone($secondaryGceZone)
  {
    $this->secondaryGceZone = $secondaryGceZone;
  }
  
  public function getSecondaryGceZone()
  {
    return $this->secondaryGceZone;
  }
}


class_alias(FetchDatabasePropertiesResponse::class, 'Google_Service_CloudComposer_FetchDatabasePropertiesResponse');
