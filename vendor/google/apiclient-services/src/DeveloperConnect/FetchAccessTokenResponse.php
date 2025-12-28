<?php


namespace Google\Service\DeveloperConnect;

class FetchAccessTokenResponse extends \Google\Collection
{
  protected $collection_key = 'scopes';
  protected $exchangeErrorType = ExchangeError::class;
  protected $exchangeErrorDataType = '';
  
  public $expirationTime;
  
  public $scopes;
  
  public $token;

  
  public function setExchangeError(ExchangeError $exchangeError)
  {
    $this->exchangeError = $exchangeError;
  }
  
  public function getExchangeError()
  {
    return $this->exchangeError;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(FetchAccessTokenResponse::class, 'Google_Service_DeveloperConnect_FetchAccessTokenResponse');
