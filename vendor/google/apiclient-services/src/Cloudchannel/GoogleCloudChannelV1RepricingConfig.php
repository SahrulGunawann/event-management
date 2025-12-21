<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RepricingConfig extends \Google\Collection
{
  
  public const REBILLING_BASIS_REBILLING_BASIS_UNSPECIFIED = 'REBILLING_BASIS_UNSPECIFIED';
  
  public const REBILLING_BASIS_COST_AT_LIST = 'COST_AT_LIST';
  
  public const REBILLING_BASIS_DIRECT_CUSTOMER_COST = 'DIRECT_CUSTOMER_COST';
  protected $collection_key = 'conditionalOverrides';
  protected $adjustmentType = GoogleCloudChannelV1RepricingAdjustment::class;
  protected $adjustmentDataType = '';
  protected $channelPartnerGranularityType = GoogleCloudChannelV1RepricingConfigChannelPartnerGranularity::class;
  protected $channelPartnerGranularityDataType = '';
  protected $conditionalOverridesType = GoogleCloudChannelV1ConditionalOverride::class;
  protected $conditionalOverridesDataType = 'array';
  protected $effectiveInvoiceMonthType = GoogleTypeDate::class;
  protected $effectiveInvoiceMonthDataType = '';
  protected $entitlementGranularityType = GoogleCloudChannelV1RepricingConfigEntitlementGranularity::class;
  protected $entitlementGranularityDataType = '';
  
  public $rebillingBasis;

  
  public function setAdjustment(GoogleCloudChannelV1RepricingAdjustment $adjustment)
  {
    $this->adjustment = $adjustment;
  }
  
  public function getAdjustment()
  {
    return $this->adjustment;
  }
  
  public function setChannelPartnerGranularity(GoogleCloudChannelV1RepricingConfigChannelPartnerGranularity $channelPartnerGranularity)
  {
    $this->channelPartnerGranularity = $channelPartnerGranularity;
  }
  
  public function getChannelPartnerGranularity()
  {
    return $this->channelPartnerGranularity;
  }
  
  public function setConditionalOverrides($conditionalOverrides)
  {
    $this->conditionalOverrides = $conditionalOverrides;
  }
  
  public function getConditionalOverrides()
  {
    return $this->conditionalOverrides;
  }
  
  public function setEffectiveInvoiceMonth(GoogleTypeDate $effectiveInvoiceMonth)
  {
    $this->effectiveInvoiceMonth = $effectiveInvoiceMonth;
  }
  
  public function getEffectiveInvoiceMonth()
  {
    return $this->effectiveInvoiceMonth;
  }
  
  public function setEntitlementGranularity(GoogleCloudChannelV1RepricingConfigEntitlementGranularity $entitlementGranularity)
  {
    $this->entitlementGranularity = $entitlementGranularity;
  }
  
  public function getEntitlementGranularity()
  {
    return $this->entitlementGranularity;
  }
  
  public function setRebillingBasis($rebillingBasis)
  {
    $this->rebillingBasis = $rebillingBasis;
  }
  
  public function getRebillingBasis()
  {
    return $this->rebillingBasis;
  }
}


class_alias(GoogleCloudChannelV1RepricingConfig::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RepricingConfig');
