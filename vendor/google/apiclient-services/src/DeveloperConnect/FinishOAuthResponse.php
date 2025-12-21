<?php


namespace Google\Service\DeveloperConnect;

class FinishOAuthResponse extends \Google\Model
{
  protected $exchangeErrorType = ExchangeError::class;
  protected $exchangeErrorDataType = '';

  
  public function setExchangeError(ExchangeError $exchangeError)
  {
    $this->exchangeError = $exchangeError;
  }
  
  public function getExchangeError()
  {
    return $this->exchangeError;
  }
}


class_alias(FinishOAuthResponse::class, 'Google_Service_DeveloperConnect_FinishOAuthResponse');
