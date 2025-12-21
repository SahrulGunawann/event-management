<?php


namespace Google\Service\Walletobjects;

class RotatingBarcodeTotpDetails extends \Google\Collection
{
  public const ALGORITHM_TOTP_ALGORITHM_UNSPECIFIED = 'TOTP_ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_TOTP_SHA1 = 'TOTP_SHA1';
  protected $collection_key = 'parameters';
  
  public $algorithm;
  protected $parametersType = RotatingBarcodeTotpDetailsTotpParameters::class;
  protected $parametersDataType = 'array';
  
  public $periodMillis;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPeriodMillis($periodMillis)
  {
    $this->periodMillis = $periodMillis;
  }
  
  public function getPeriodMillis()
  {
    return $this->periodMillis;
  }
}


class_alias(RotatingBarcodeTotpDetails::class, 'Google_Service_Walletobjects_RotatingBarcodeTotpDetails');
