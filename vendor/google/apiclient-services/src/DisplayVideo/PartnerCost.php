<?php


namespace Google\Service\DisplayVideo;

class PartnerCost extends \Google\Model
{
  
  public const COST_TYPE_PARTNER_COST_TYPE_UNSPECIFIED = 'PARTNER_COST_TYPE_UNSPECIFIED';
  
  public const COST_TYPE_PARTNER_COST_TYPE_ADLOOX = 'PARTNER_COST_TYPE_ADLOOX';
  
  public const COST_TYPE_PARTNER_COST_TYPE_ADLOOX_PREBID = 'PARTNER_COST_TYPE_ADLOOX_PREBID';
  
  public const COST_TYPE_PARTNER_COST_TYPE_ADSAFE = 'PARTNER_COST_TYPE_ADSAFE';
  
  public const COST_TYPE_PARTNER_COST_TYPE_ADXPOSE = 'PARTNER_COST_TYPE_ADXPOSE';
  
  public const COST_TYPE_PARTNER_COST_TYPE_AGGREGATE_KNOWLEDGE = 'PARTNER_COST_TYPE_AGGREGATE_KNOWLEDGE';
  
  public const COST_TYPE_PARTNER_COST_TYPE_AGENCY_TRADING_DESK = 'PARTNER_COST_TYPE_AGENCY_TRADING_DESK';
  
  public const COST_TYPE_PARTNER_COST_TYPE_DV360_FEE = 'PARTNER_COST_TYPE_DV360_FEE';
  
  public const COST_TYPE_PARTNER_COST_TYPE_COMSCORE_VCE = 'PARTNER_COST_TYPE_COMSCORE_VCE';
  
  public const COST_TYPE_PARTNER_COST_TYPE_DATA_MANAGEMENT_PLATFORM = 'PARTNER_COST_TYPE_DATA_MANAGEMENT_PLATFORM';
  
  public const COST_TYPE_PARTNER_COST_TYPE_DEFAULT = 'PARTNER_COST_TYPE_DEFAULT';
  
  public const COST_TYPE_PARTNER_COST_TYPE_DOUBLE_VERIFY = 'PARTNER_COST_TYPE_DOUBLE_VERIFY';
  
  public const COST_TYPE_PARTNER_COST_TYPE_DOUBLE_VERIFY_PREBID = 'PARTNER_COST_TYPE_DOUBLE_VERIFY_PREBID';
  
  public const COST_TYPE_PARTNER_COST_TYPE_EVIDON = 'PARTNER_COST_TYPE_EVIDON';
  
  public const COST_TYPE_PARTNER_COST_TYPE_INTEGRAL_AD_SCIENCE_VIDEO = 'PARTNER_COST_TYPE_INTEGRAL_AD_SCIENCE_VIDEO';
  
  public const COST_TYPE_PARTNER_COST_TYPE_INTEGRAL_AD_SCIENCE_PREBID = 'PARTNER_COST_TYPE_INTEGRAL_AD_SCIENCE_PREBID';
  
  public const COST_TYPE_PARTNER_COST_TYPE_MEDIA_COST_DATA = 'PARTNER_COST_TYPE_MEDIA_COST_DATA';
  
  public const COST_TYPE_PARTNER_COST_TYPE_MOAT_VIDEO = 'PARTNER_COST_TYPE_MOAT_VIDEO';
  
  public const COST_TYPE_PARTNER_COST_TYPE_NIELSEN_DAR = 'PARTNER_COST_TYPE_NIELSEN_DAR';
  
  public const COST_TYPE_PARTNER_COST_TYPE_SHOP_LOCAL = 'PARTNER_COST_TYPE_SHOP_LOCAL';
  
  public const COST_TYPE_PARTNER_COST_TYPE_TERACENT = 'PARTNER_COST_TYPE_TERACENT';
  
  public const COST_TYPE_PARTNER_COST_TYPE_THIRD_PARTY_AD_SERVER = 'PARTNER_COST_TYPE_THIRD_PARTY_AD_SERVER';
  
  public const COST_TYPE_PARTNER_COST_TYPE_TRUST_METRICS = 'PARTNER_COST_TYPE_TRUST_METRICS';
  
  public const COST_TYPE_PARTNER_COST_TYPE_VIZU = 'PARTNER_COST_TYPE_VIZU';
  
  public const COST_TYPE_PARTNER_COST_TYPE_CUSTOM_FEE_1 = 'PARTNER_COST_TYPE_CUSTOM_FEE_1';
  
  public const COST_TYPE_PARTNER_COST_TYPE_CUSTOM_FEE_2 = 'PARTNER_COST_TYPE_CUSTOM_FEE_2';
  
  public const COST_TYPE_PARTNER_COST_TYPE_CUSTOM_FEE_3 = 'PARTNER_COST_TYPE_CUSTOM_FEE_3';
  
  public const COST_TYPE_PARTNER_COST_TYPE_CUSTOM_FEE_4 = 'PARTNER_COST_TYPE_CUSTOM_FEE_4';
  
  public const COST_TYPE_PARTNER_COST_TYPE_CUSTOM_FEE_5 = 'PARTNER_COST_TYPE_CUSTOM_FEE_5';
  
  public const COST_TYPE_PARTNER_COST_TYPE_SCIBIDS_FEE = 'PARTNER_COST_TYPE_SCIBIDS_FEE';
  
  public const FEE_TYPE_PARTNER_COST_FEE_TYPE_UNSPECIFIED = 'PARTNER_COST_FEE_TYPE_UNSPECIFIED';
  
  public const FEE_TYPE_PARTNER_COST_FEE_TYPE_CPM_FEE = 'PARTNER_COST_FEE_TYPE_CPM_FEE';
  
  public const FEE_TYPE_PARTNER_COST_FEE_TYPE_MEDIA_FEE = 'PARTNER_COST_FEE_TYPE_MEDIA_FEE';
  
  public const INVOICE_TYPE_PARTNER_COST_INVOICE_TYPE_UNSPECIFIED = 'PARTNER_COST_INVOICE_TYPE_UNSPECIFIED';
  
  public const INVOICE_TYPE_PARTNER_COST_INVOICE_TYPE_DV360 = 'PARTNER_COST_INVOICE_TYPE_DV360';
  
  public const INVOICE_TYPE_PARTNER_COST_INVOICE_TYPE_PARTNER = 'PARTNER_COST_INVOICE_TYPE_PARTNER';
  
  public $costType;
  
  public $feeAmount;
  
  public $feePercentageMillis;
  
  public $feeType;
  
  public $invoiceType;

  
  public function setCostType($costType)
  {
    $this->costType = $costType;
  }
  
  public function getCostType()
  {
    return $this->costType;
  }
  
  public function setFeeAmount($feeAmount)
  {
    $this->feeAmount = $feeAmount;
  }
  
  public function getFeeAmount()
  {
    return $this->feeAmount;
  }
  
  public function setFeePercentageMillis($feePercentageMillis)
  {
    $this->feePercentageMillis = $feePercentageMillis;
  }
  
  public function getFeePercentageMillis()
  {
    return $this->feePercentageMillis;
  }
  
  public function setFeeType($feeType)
  {
    $this->feeType = $feeType;
  }
  
  public function getFeeType()
  {
    return $this->feeType;
  }
  
  public function setInvoiceType($invoiceType)
  {
    $this->invoiceType = $invoiceType;
  }
  
  public function getInvoiceType()
  {
    return $this->invoiceType;
  }
}


class_alias(PartnerCost::class, 'Google_Service_DisplayVideo_PartnerCost');
