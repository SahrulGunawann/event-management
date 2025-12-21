<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DateShiftConfig extends \Google\Model
{
  protected $contextType = GooglePrivacyDlpV2FieldId::class;
  protected $contextDataType = '';
  protected $cryptoKeyType = GooglePrivacyDlpV2CryptoKey::class;
  protected $cryptoKeyDataType = '';
  
  public $lowerBoundDays;
  
  public $upperBoundDays;

  
  public function setContext(GooglePrivacyDlpV2FieldId $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setCryptoKey(GooglePrivacyDlpV2CryptoKey $cryptoKey)
  {
    $this->cryptoKey = $cryptoKey;
  }
  
  public function getCryptoKey()
  {
    return $this->cryptoKey;
  }
  
  public function setLowerBoundDays($lowerBoundDays)
  {
    $this->lowerBoundDays = $lowerBoundDays;
  }
  
  public function getLowerBoundDays()
  {
    return $this->lowerBoundDays;
  }
  
  public function setUpperBoundDays($upperBoundDays)
  {
    $this->upperBoundDays = $upperBoundDays;
  }
  
  public function getUpperBoundDays()
  {
    return $this->upperBoundDays;
  }
}


class_alias(GooglePrivacyDlpV2DateShiftConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2DateShiftConfig');
