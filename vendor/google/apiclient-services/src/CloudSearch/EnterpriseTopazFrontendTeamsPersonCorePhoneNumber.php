<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazFrontendTeamsPersonCorePhoneNumber extends \Google\Model
{
  public const TYPE_UNKNOWN = 'UNKNOWN';
  public const TYPE_MOBILE = 'MOBILE';
  public const TYPE_OFFICE = 'OFFICE';
  public const TYPE_OTHER = 'OTHER';
  
  public $phoneNumber;
  protected $phoneUrlType = SafeUrlProto::class;
  protected $phoneUrlDataType = '';
  
  public $type;

  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPhoneUrl(SafeUrlProto $phoneUrl)
  {
    $this->phoneUrl = $phoneUrl;
  }
  
  public function getPhoneUrl()
  {
    return $this->phoneUrl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(EnterpriseTopazFrontendTeamsPersonCorePhoneNumber::class, 'Google_Service_CloudSearch_EnterpriseTopazFrontendTeamsPersonCorePhoneNumber');
