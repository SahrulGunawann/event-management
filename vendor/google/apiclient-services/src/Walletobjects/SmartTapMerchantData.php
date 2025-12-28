<?php


namespace Google\Service\Walletobjects;

class SmartTapMerchantData extends \Google\Collection
{
  protected $collection_key = 'authenticationKeys';
  protected $authenticationKeysType = AuthenticationKey::class;
  protected $authenticationKeysDataType = 'array';
  
  public $smartTapMerchantId;

  
  public function setAuthenticationKeys($authenticationKeys)
  {
    $this->authenticationKeys = $authenticationKeys;
  }
  
  public function getAuthenticationKeys()
  {
    return $this->authenticationKeys;
  }
  
  public function setSmartTapMerchantId($smartTapMerchantId)
  {
    $this->smartTapMerchantId = $smartTapMerchantId;
  }
  
  public function getSmartTapMerchantId()
  {
    return $this->smartTapMerchantId;
  }
}


class_alias(SmartTapMerchantData::class, 'Google_Service_Walletobjects_SmartTapMerchantData');
