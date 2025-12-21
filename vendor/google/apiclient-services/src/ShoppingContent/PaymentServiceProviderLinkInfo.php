<?php


namespace Google\Service\ShoppingContent;

class PaymentServiceProviderLinkInfo extends \Google\Model
{
  
  public $externalAccountBusinessCountry;
  
  public $externalAccountId;

  
  public function setExternalAccountBusinessCountry($externalAccountBusinessCountry)
  {
    $this->externalAccountBusinessCountry = $externalAccountBusinessCountry;
  }
  
  public function getExternalAccountBusinessCountry()
  {
    return $this->externalAccountBusinessCountry;
  }
  
  public function setExternalAccountId($externalAccountId)
  {
    $this->externalAccountId = $externalAccountId;
  }
  
  public function getExternalAccountId()
  {
    return $this->externalAccountId;
  }
}


class_alias(PaymentServiceProviderLinkInfo::class, 'Google_Service_ShoppingContent_PaymentServiceProviderLinkInfo');
