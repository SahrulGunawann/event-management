<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueDomain extends \Google\Model
{
  
  public const DOMAIN_CATEGORY_DOMAIN_CATEGORY_UNSPECIFIED = 'DOMAIN_CATEGORY_UNSPECIFIED';
  
  public const DOMAIN_CATEGORY_AI = 'AI';
  
  public const DOMAIN_CATEGORY_CODE = 'CODE';
  
  public const DOMAIN_CATEGORY_CONTAINER = 'CONTAINER';
  
  public const DOMAIN_CATEGORY_DATA = 'DATA';
  
  public const DOMAIN_CATEGORY_IDENTITY_AND_ACCESS = 'IDENTITY_AND_ACCESS';
  
  public const DOMAIN_CATEGORY_VULNERABILITY = 'VULNERABILITY';
  
  public const DOMAIN_CATEGORY_THREAT = 'THREAT';
  
  public $domainCategory;

  
  public function setDomainCategory($domainCategory)
  {
    $this->domainCategory = $domainCategory;
  }
  
  public function getDomainCategory()
  {
    return $this->domainCategory;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueDomain::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueDomain');
