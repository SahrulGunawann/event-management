<?php


namespace Google\Service\NetworkSecurity;

class MTLSPolicy extends \Google\Collection
{
  
  public const CLIENT_VALIDATION_MODE_CLIENT_VALIDATION_MODE_UNSPECIFIED = 'CLIENT_VALIDATION_MODE_UNSPECIFIED';
  
  public const CLIENT_VALIDATION_MODE_ALLOW_INVALID_OR_MISSING_CLIENT_CERT = 'ALLOW_INVALID_OR_MISSING_CLIENT_CERT';
  
  public const CLIENT_VALIDATION_MODE_REJECT_INVALID = 'REJECT_INVALID';
  protected $collection_key = 'clientValidationCa';
  protected $clientValidationCaType = ValidationCA::class;
  protected $clientValidationCaDataType = 'array';
  
  public $clientValidationMode;
  
  public $clientValidationTrustConfig;

  
  public function setClientValidationCa($clientValidationCa)
  {
    $this->clientValidationCa = $clientValidationCa;
  }
  
  public function getClientValidationCa()
  {
    return $this->clientValidationCa;
  }
  
  public function setClientValidationMode($clientValidationMode)
  {
    $this->clientValidationMode = $clientValidationMode;
  }
  
  public function getClientValidationMode()
  {
    return $this->clientValidationMode;
  }
  
  public function setClientValidationTrustConfig($clientValidationTrustConfig)
  {
    $this->clientValidationTrustConfig = $clientValidationTrustConfig;
  }
  
  public function getClientValidationTrustConfig()
  {
    return $this->clientValidationTrustConfig;
  }
}


class_alias(MTLSPolicy::class, 'Google_Service_NetworkSecurity_MTLSPolicy');
