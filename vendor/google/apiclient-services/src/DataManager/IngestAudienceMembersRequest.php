<?php


namespace Google\Service\DataManager;

class IngestAudienceMembersRequest extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_HEX = 'HEX';
  
  public const ENCODING_BASE64 = 'BASE64';
  protected $collection_key = 'destinations';
  protected $audienceMembersType = AudienceMember::class;
  protected $audienceMembersDataType = 'array';
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  protected $destinationsType = Destination::class;
  protected $destinationsDataType = 'array';
  
  public $encoding;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  protected $termsOfServiceType = TermsOfService::class;
  protected $termsOfServiceDataType = '';
  
  public $validateOnly;

  
  public function setAudienceMembers($audienceMembers)
  {
    $this->audienceMembers = $audienceMembers;
  }
  
  public function getAudienceMembers()
  {
    return $this->audienceMembers;
  }
  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setTermsOfService(TermsOfService $termsOfService)
  {
    $this->termsOfService = $termsOfService;
  }
  
  public function getTermsOfService()
  {
    return $this->termsOfService;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(IngestAudienceMembersRequest::class, 'Google_Service_DataManager_IngestAudienceMembersRequest');
