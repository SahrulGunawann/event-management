<?php


namespace Google\Service\DataManager;

class AudienceMember extends \Google\Collection
{
  protected $collection_key = 'destinationReferences';
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  
  public $destinationReferences;
  protected $mobileDataType = MobileData::class;
  protected $mobileDataDataType = '';
  protected $pairDataType = PairData::class;
  protected $pairDataDataType = '';
  protected $userDataType = UserData::class;
  protected $userDataDataType = '';

  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  
  public function setDestinationReferences($destinationReferences)
  {
    $this->destinationReferences = $destinationReferences;
  }
  
  public function getDestinationReferences()
  {
    return $this->destinationReferences;
  }
  
  public function setMobileData(MobileData $mobileData)
  {
    $this->mobileData = $mobileData;
  }
  
  public function getMobileData()
  {
    return $this->mobileData;
  }
  
  public function setPairData(PairData $pairData)
  {
    $this->pairData = $pairData;
  }
  
  public function getPairData()
  {
    return $this->pairData;
  }
  
  public function setUserData(UserData $userData)
  {
    $this->userData = $userData;
  }
  
  public function getUserData()
  {
    return $this->userData;
  }
}


class_alias(AudienceMember::class, 'Google_Service_DataManager_AudienceMember');
