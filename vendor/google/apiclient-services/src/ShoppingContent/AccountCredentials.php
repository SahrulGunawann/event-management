<?php


namespace Google\Service\ShoppingContent;

class AccountCredentials extends \Google\Model
{
  
  public const PURPOSE_ACCOUNT_CREDENTIALS_PURPOSE_UNSPECIFIED = 'ACCOUNT_CREDENTIALS_PURPOSE_UNSPECIFIED';
  
  public const PURPOSE_SHOPIFY_ORDER_MANAGEMENT = 'SHOPIFY_ORDER_MANAGEMENT';
  
  public const PURPOSE_SHOPIFY_INTEGRATION = 'SHOPIFY_INTEGRATION';
  
  public $accessToken;
  
  public $expiresIn;
  
  public $purpose;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setExpiresIn($expiresIn)
  {
    $this->expiresIn = $expiresIn;
  }
  
  public function getExpiresIn()
  {
    return $this->expiresIn;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
}


class_alias(AccountCredentials::class, 'Google_Service_ShoppingContent_AccountCredentials');
