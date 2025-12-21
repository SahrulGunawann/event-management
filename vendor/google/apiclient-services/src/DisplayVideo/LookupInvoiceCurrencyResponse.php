<?php


namespace Google\Service\DisplayVideo;

class LookupInvoiceCurrencyResponse extends \Google\Model
{
  
  public $currencyCode;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
}


class_alias(LookupInvoiceCurrencyResponse::class, 'Google_Service_DisplayVideo_LookupInvoiceCurrencyResponse');
