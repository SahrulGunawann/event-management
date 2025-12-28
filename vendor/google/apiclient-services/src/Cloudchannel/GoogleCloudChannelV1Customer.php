<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Customer extends \Google\Model
{
  
  public const CUSTOMER_ATTESTATION_STATE_CUSTOMER_ATTESTATION_STATE_UNSPECIFIED = 'CUSTOMER_ATTESTATION_STATE_UNSPECIFIED';
  
  public const CUSTOMER_ATTESTATION_STATE_EXEMPT = 'EXEMPT';
  
  public const CUSTOMER_ATTESTATION_STATE_NON_EXEMPT_AND_INFO_VERIFIED = 'NON_EXEMPT_AND_INFO_VERIFIED';
  
  public $alternateEmail;
  
  public $channelPartnerId;
  
  public $cloudIdentityId;
  protected $cloudIdentityInfoType = GoogleCloudChannelV1CloudIdentityInfo::class;
  protected $cloudIdentityInfoDataType = '';
  
  public $correlationId;
  
  public $createTime;
  
  public $customerAttestationState;
  
  public $domain;
  
  public $languageCode;
  
  public $name;
  
  public $orgDisplayName;
  protected $orgPostalAddressType = GoogleTypePostalAddress::class;
  protected $orgPostalAddressDataType = '';
  protected $primaryContactInfoType = GoogleCloudChannelV1ContactInfo::class;
  protected $primaryContactInfoDataType = '';
  
  public $updateTime;

  
  public function setAlternateEmail($alternateEmail)
  {
    $this->alternateEmail = $alternateEmail;
  }
  
  public function getAlternateEmail()
  {
    return $this->alternateEmail;
  }
  
  public function setChannelPartnerId($channelPartnerId)
  {
    $this->channelPartnerId = $channelPartnerId;
  }
  
  public function getChannelPartnerId()
  {
    return $this->channelPartnerId;
  }
  
  public function setCloudIdentityId($cloudIdentityId)
  {
    $this->cloudIdentityId = $cloudIdentityId;
  }
  
  public function getCloudIdentityId()
  {
    return $this->cloudIdentityId;
  }
  
  public function setCloudIdentityInfo(GoogleCloudChannelV1CloudIdentityInfo $cloudIdentityInfo)
  {
    $this->cloudIdentityInfo = $cloudIdentityInfo;
  }
  
  public function getCloudIdentityInfo()
  {
    return $this->cloudIdentityInfo;
  }
  
  public function setCorrelationId($correlationId)
  {
    $this->correlationId = $correlationId;
  }
  
  public function getCorrelationId()
  {
    return $this->correlationId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerAttestationState($customerAttestationState)
  {
    $this->customerAttestationState = $customerAttestationState;
  }
  
  public function getCustomerAttestationState()
  {
    return $this->customerAttestationState;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgDisplayName($orgDisplayName)
  {
    $this->orgDisplayName = $orgDisplayName;
  }
  
  public function getOrgDisplayName()
  {
    return $this->orgDisplayName;
  }
  
  public function setOrgPostalAddress(GoogleTypePostalAddress $orgPostalAddress)
  {
    $this->orgPostalAddress = $orgPostalAddress;
  }
  
  public function getOrgPostalAddress()
  {
    return $this->orgPostalAddress;
  }
  
  public function setPrimaryContactInfo(GoogleCloudChannelV1ContactInfo $primaryContactInfo)
  {
    $this->primaryContactInfo = $primaryContactInfo;
  }
  
  public function getPrimaryContactInfo()
  {
    return $this->primaryContactInfo;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudChannelV1Customer::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Customer');
