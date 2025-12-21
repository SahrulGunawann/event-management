<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ConditionalOverride extends \Google\Model
{
  
  public const REBILLING_BASIS_REBILLING_BASIS_UNSPECIFIED = 'REBILLING_BASIS_UNSPECIFIED';
  
  public const REBILLING_BASIS_COST_AT_LIST = 'COST_AT_LIST';
  
  public const REBILLING_BASIS_DIRECT_CUSTOMER_COST = 'DIRECT_CUSTOMER_COST';
  protected $adjustmentType = GoogleCloudChannelV1RepricingAdjustment::class;
  protected $adjustmentDataType = '';
  
  public $rebillingBasis;
  protected $repricingConditionType = GoogleCloudChannelV1RepricingCondition::class;
  protected $repricingConditionDataType = '';

  
  public function setAdjustment(GoogleCloudChannelV1RepricingAdjustment $adjustment)
  {
    $this->adjustment = $adjustment;
  }
  
  public function getAdjustment()
  {
    return $this->adjustment;
  }
  
  public function setRebillingBasis($rebillingBasis)
  {
    $this->rebillingBasis = $rebillingBasis;
  }
  
  public function getRebillingBasis()
  {
    return $this->rebillingBasis;
  }
  
  public function setRepricingCondition(GoogleCloudChannelV1RepricingCondition $repricingCondition)
  {
    $this->repricingCondition = $repricingCondition;
  }
  
  public function getRepricingCondition()
  {
    return $this->repricingCondition;
  }
}


class_alias(GoogleCloudChannelV1ConditionalOverride::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ConditionalOverride');
