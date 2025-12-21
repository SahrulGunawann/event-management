<?php


namespace Google\Service\CCAIPlatform;

class ContactCenterQuota extends \Google\Collection
{
  protected $collection_key = 'quotas';
  
  public $contactCenterCountLimit;
  
  public $contactCenterCountSum;
  protected $quotasType = Quota::class;
  protected $quotasDataType = 'array';

  
  public function setContactCenterCountLimit($contactCenterCountLimit)
  {
    $this->contactCenterCountLimit = $contactCenterCountLimit;
  }
  
  public function getContactCenterCountLimit()
  {
    return $this->contactCenterCountLimit;
  }
  
  public function setContactCenterCountSum($contactCenterCountSum)
  {
    $this->contactCenterCountSum = $contactCenterCountSum;
  }
  
  public function getContactCenterCountSum()
  {
    return $this->contactCenterCountSum;
  }
  
  public function setQuotas($quotas)
  {
    $this->quotas = $quotas;
  }
  
  public function getQuotas()
  {
    return $this->quotas;
  }
}


class_alias(ContactCenterQuota::class, 'Google_Service_CCAIPlatform_ContactCenterQuota');
