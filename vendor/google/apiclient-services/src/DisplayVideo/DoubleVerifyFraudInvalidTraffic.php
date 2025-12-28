<?php


namespace Google\Service\DisplayVideo;

class DoubleVerifyFraudInvalidTraffic extends \Google\Model
{
  
  public const AVOIDED_FRAUD_OPTION_FRAUD_UNSPECIFIED = 'FRAUD_UNSPECIFIED';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_100 = 'AD_IMPRESSION_FRAUD_100';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_50 = 'AD_IMPRESSION_FRAUD_50';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_25 = 'AD_IMPRESSION_FRAUD_25';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_10 = 'AD_IMPRESSION_FRAUD_10';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_8 = 'AD_IMPRESSION_FRAUD_8';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_6 = 'AD_IMPRESSION_FRAUD_6';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_4 = 'AD_IMPRESSION_FRAUD_4';
  
  public const AVOIDED_FRAUD_OPTION_AD_IMPRESSION_FRAUD_2 = 'AD_IMPRESSION_FRAUD_2';
  
  public $avoidInsufficientOption;
  
  public $avoidedFraudOption;

  
  public function setAvoidInsufficientOption($avoidInsufficientOption)
  {
    $this->avoidInsufficientOption = $avoidInsufficientOption;
  }
  
  public function getAvoidInsufficientOption()
  {
    return $this->avoidInsufficientOption;
  }
  
  public function setAvoidedFraudOption($avoidedFraudOption)
  {
    $this->avoidedFraudOption = $avoidedFraudOption;
  }
  
  public function getAvoidedFraudOption()
  {
    return $this->avoidedFraudOption;
  }
}


class_alias(DoubleVerifyFraudInvalidTraffic::class, 'Google_Service_DisplayVideo_DoubleVerifyFraudInvalidTraffic');
