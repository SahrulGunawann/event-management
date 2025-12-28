<?php


namespace Google\Service\DataManager;

class RemoveAudienceMembersRequest extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_HEX = 'HEX';
  
  public const ENCODING_BASE64 = 'BASE64';
  protected $collection_key = 'destinations';
  protected $audienceMembersType = AudienceMember::class;
  protected $audienceMembersDataType = 'array';
  protected $destinationsType = Destination::class;
  protected $destinationsDataType = 'array';
  
  public $encoding;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  
  public $validateOnly;

  
  public function setAudienceMembers($audienceMembers)
  {
    $this->audienceMembers = $audienceMembers;
  }
  
  public function getAudienceMembers()
  {
    return $this->audienceMembers;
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
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(RemoveAudienceMembersRequest::class, 'Google_Service_DataManager_RemoveAudienceMembersRequest');
