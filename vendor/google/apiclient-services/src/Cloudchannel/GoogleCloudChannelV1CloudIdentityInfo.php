<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CloudIdentityInfo extends \Google\Model
{
  
  public const CUSTOMER_TYPE_CUSTOMER_TYPE_UNSPECIFIED = 'CUSTOMER_TYPE_UNSPECIFIED';
  
  public const CUSTOMER_TYPE_DOMAIN = 'DOMAIN';
  
  public const CUSTOMER_TYPE_TEAM = 'TEAM';
  
  public $adminConsoleUri;
  
  public $alternateEmail;
  
  public $customerType;
  protected $eduDataType = GoogleCloudChannelV1EduData::class;
  protected $eduDataDataType = '';
  
  public $isDomainVerified;
  
  public $languageCode;
  
  public $phoneNumber;
  
  public $primaryDomain;

  
  public function setAdminConsoleUri($adminConsoleUri)
  {
    $this->adminConsoleUri = $adminConsoleUri;
  }
  
  public function getAdminConsoleUri()
  {
    return $this->adminConsoleUri;
  }
  
  public function setAlternateEmail($alternateEmail)
  {
    $this->alternateEmail = $alternateEmail;
  }
  
  public function getAlternateEmail()
  {
    return $this->alternateEmail;
  }
  
  public function setCustomerType($customerType)
  {
    $this->customerType = $customerType;
  }
  
  public function getCustomerType()
  {
    return $this->customerType;
  }
  
  public function setEduData(GoogleCloudChannelV1EduData $eduData)
  {
    $this->eduData = $eduData;
  }
  
  public function getEduData()
  {
    return $this->eduData;
  }
  
  public function setIsDomainVerified($isDomainVerified)
  {
    $this->isDomainVerified = $isDomainVerified;
  }
  
  public function getIsDomainVerified()
  {
    return $this->isDomainVerified;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPrimaryDomain($primaryDomain)
  {
    $this->primaryDomain = $primaryDomain;
  }
  
  public function getPrimaryDomain()
  {
    return $this->primaryDomain;
  }
}


class_alias(GoogleCloudChannelV1CloudIdentityInfo::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CloudIdentityInfo');
