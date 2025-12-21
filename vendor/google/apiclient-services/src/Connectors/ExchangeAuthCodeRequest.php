<?php


namespace Google\Service\Connectors;

class ExchangeAuthCodeRequest extends \Google\Model
{
  protected $authCodeDataType = AuthCodeData::class;
  protected $authCodeDataDataType = '';

  
  public function setAuthCodeData(AuthCodeData $authCodeData)
  {
    $this->authCodeData = $authCodeData;
  }
  
  public function getAuthCodeData()
  {
    return $this->authCodeData;
  }
}


class_alias(ExchangeAuthCodeRequest::class, 'Google_Service_Connectors_ExchangeAuthCodeRequest');
