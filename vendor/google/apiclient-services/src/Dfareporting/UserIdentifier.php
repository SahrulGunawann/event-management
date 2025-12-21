<?php


namespace Google\Service\Dfareporting;

class UserIdentifier extends \Google\Model
{
  protected $addressInfoType = OfflineUserAddressInfo::class;
  protected $addressInfoDataType = '';
  
  public $hashedEmail;
  
  public $hashedPhoneNumber;

  
  public function setAddressInfo(OfflineUserAddressInfo $addressInfo)
  {
    $this->addressInfo = $addressInfo;
  }
  
  public function getAddressInfo()
  {
    return $this->addressInfo;
  }
  
  public function setHashedEmail($hashedEmail)
  {
    $this->hashedEmail = $hashedEmail;
  }
  
  public function getHashedEmail()
  {
    return $this->hashedEmail;
  }
  
  public function setHashedPhoneNumber($hashedPhoneNumber)
  {
    $this->hashedPhoneNumber = $hashedPhoneNumber;
  }
  
  public function getHashedPhoneNumber()
  {
    return $this->hashedPhoneNumber;
  }
}


class_alias(UserIdentifier::class, 'Google_Service_Dfareporting_UserIdentifier');
