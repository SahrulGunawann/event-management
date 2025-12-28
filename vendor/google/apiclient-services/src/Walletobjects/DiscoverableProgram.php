<?php


namespace Google\Service\Walletobjects;

class DiscoverableProgram extends \Google\Model
{
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_TRUSTED_TESTERS = 'TRUSTED_TESTERS';
  
  public const STATE_trustedTesters = 'trustedTesters';
  
  public const STATE_LIVE = 'LIVE';
  
  public const STATE_live = 'live';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_disabled = 'disabled';
  protected $merchantSigninInfoType = DiscoverableProgramMerchantSigninInfo::class;
  protected $merchantSigninInfoDataType = '';
  protected $merchantSignupInfoType = DiscoverableProgramMerchantSignupInfo::class;
  protected $merchantSignupInfoDataType = '';
  
  public $state;

  
  public function setMerchantSigninInfo(DiscoverableProgramMerchantSigninInfo $merchantSigninInfo)
  {
    $this->merchantSigninInfo = $merchantSigninInfo;
  }
  
  public function getMerchantSigninInfo()
  {
    return $this->merchantSigninInfo;
  }
  
  public function setMerchantSignupInfo(DiscoverableProgramMerchantSignupInfo $merchantSignupInfo)
  {
    $this->merchantSignupInfo = $merchantSignupInfo;
  }
  
  public function getMerchantSignupInfo()
  {
    return $this->merchantSignupInfo;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(DiscoverableProgram::class, 'Google_Service_Walletobjects_DiscoverableProgram');
