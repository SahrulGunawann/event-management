<?php


namespace Google\Service\Walletobjects;

class DiscoverableProgramMerchantSignupInfo extends \Google\Collection
{
  protected $collection_key = 'signupSharedDatas';
  
  public $signupSharedDatas;
  protected $signupWebsiteType = Uri::class;
  protected $signupWebsiteDataType = '';

  
  public function setSignupSharedDatas($signupSharedDatas)
  {
    $this->signupSharedDatas = $signupSharedDatas;
  }
  
  public function getSignupSharedDatas()
  {
    return $this->signupSharedDatas;
  }
  
  public function setSignupWebsite(Uri $signupWebsite)
  {
    $this->signupWebsite = $signupWebsite;
  }
  
  public function getSignupWebsite()
  {
    return $this->signupWebsite;
  }
}


class_alias(DiscoverableProgramMerchantSignupInfo::class, 'Google_Service_Walletobjects_DiscoverableProgramMerchantSignupInfo');
