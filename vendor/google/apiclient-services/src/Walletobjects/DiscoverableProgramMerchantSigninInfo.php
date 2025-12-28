<?php


namespace Google\Service\Walletobjects;

class DiscoverableProgramMerchantSigninInfo extends \Google\Model
{
  protected $signinWebsiteType = Uri::class;
  protected $signinWebsiteDataType = '';

  
  public function setSigninWebsite(Uri $signinWebsite)
  {
    $this->signinWebsite = $signinWebsite;
  }
  
  public function getSigninWebsite()
  {
    return $this->signinWebsite;
  }
}


class_alias(DiscoverableProgramMerchantSigninInfo::class, 'Google_Service_Walletobjects_DiscoverableProgramMerchantSigninInfo');
