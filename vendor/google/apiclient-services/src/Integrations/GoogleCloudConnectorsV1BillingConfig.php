<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1BillingConfig extends \Google\Model
{
  
  public const BILLING_CATEGORY_BILLING_CATEGORY_UNSPECIFIED = 'BILLING_CATEGORY_UNSPECIFIED';
  
  public const BILLING_CATEGORY_GCP_AND_TECHNICAL_CONNECTOR = 'GCP_AND_TECHNICAL_CONNECTOR';
  
  public const BILLING_CATEGORY_NON_GCP_CONNECTOR = 'NON_GCP_CONNECTOR';
  
  public $billingCategory;

  
  public function setBillingCategory($billingCategory)
  {
    $this->billingCategory = $billingCategory;
  }
  
  public function getBillingCategory()
  {
    return $this->billingCategory;
  }
}


class_alias(GoogleCloudConnectorsV1BillingConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1BillingConfig');
