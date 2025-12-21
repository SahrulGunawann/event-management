<?php


namespace Google\Service\AndroidPublisher;

class SubscribeWithGoogleInfo extends \Google\Model
{
  
  public $emailAddress;
  
  public $familyName;
  
  public $givenName;
  
  public $profileId;
  
  public $profileName;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setGivenName($givenName)
  {
    $this->givenName = $givenName;
  }
  
  public function getGivenName()
  {
    return $this->givenName;
  }
  
  public function setProfileId($profileId)
  {
    $this->profileId = $profileId;
  }
  
  public function getProfileId()
  {
    return $this->profileId;
  }
  
  public function setProfileName($profileName)
  {
    $this->profileName = $profileName;
  }
  
  public function getProfileName()
  {
    return $this->profileName;
  }
}


class_alias(SubscribeWithGoogleInfo::class, 'Google_Service_AndroidPublisher_SubscribeWithGoogleInfo');
