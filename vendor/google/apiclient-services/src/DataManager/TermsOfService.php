<?php


namespace Google\Service\DataManager;

class TermsOfService extends \Google\Model
{
  
  public const CUSTOMER_MATCH_TERMS_OF_SERVICE_STATUS_TERMS_OF_SERVICE_STATUS_UNSPECIFIED = 'TERMS_OF_SERVICE_STATUS_UNSPECIFIED';
  
  public const CUSTOMER_MATCH_TERMS_OF_SERVICE_STATUS_ACCEPTED = 'ACCEPTED';
  
  public const CUSTOMER_MATCH_TERMS_OF_SERVICE_STATUS_REJECTED = 'REJECTED';
  
  public $customerMatchTermsOfServiceStatus;

  
  public function setCustomerMatchTermsOfServiceStatus($customerMatchTermsOfServiceStatus)
  {
    $this->customerMatchTermsOfServiceStatus = $customerMatchTermsOfServiceStatus;
  }
  
  public function getCustomerMatchTermsOfServiceStatus()
  {
    return $this->customerMatchTermsOfServiceStatus;
  }
}


class_alias(TermsOfService::class, 'Google_Service_DataManager_TermsOfService');
