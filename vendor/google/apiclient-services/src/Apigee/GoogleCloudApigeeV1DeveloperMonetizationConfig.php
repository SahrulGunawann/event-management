<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeveloperMonetizationConfig extends \Google\Model
{
  
  public const BILLING_TYPE_BILLING_TYPE_UNSPECIFIED = 'BILLING_TYPE_UNSPECIFIED';
  
  public const BILLING_TYPE_PREPAID = 'PREPAID';
  
  public const BILLING_TYPE_POSTPAID = 'POSTPAID';
  
  public $billingType;

  
  public function setBillingType($billingType)
  {
    $this->billingType = $billingType;
  }
  
  public function getBillingType()
  {
    return $this->billingType;
  }
}


class_alias(GoogleCloudApigeeV1DeveloperMonetizationConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeveloperMonetizationConfig');
