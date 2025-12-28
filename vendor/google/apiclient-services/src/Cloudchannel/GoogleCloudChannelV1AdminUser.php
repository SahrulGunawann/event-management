<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1AdminUser extends \Google\Model
{
  
  public $email;
  
  public $familyName;
  
  public $givenName;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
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
}


class_alias(GoogleCloudChannelV1AdminUser::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1AdminUser');
