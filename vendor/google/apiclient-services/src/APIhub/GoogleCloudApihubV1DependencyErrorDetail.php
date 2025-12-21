<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DependencyErrorDetail extends \Google\Model
{
  
  public const ERROR_ERROR_UNSPECIFIED = 'ERROR_UNSPECIFIED';
  
  public const ERROR_SUPPLIER_NOT_FOUND = 'SUPPLIER_NOT_FOUND';
  
  public const ERROR_SUPPLIER_RECREATED = 'SUPPLIER_RECREATED';
  
  public $error;
  
  public $errorTime;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setErrorTime($errorTime)
  {
    $this->errorTime = $errorTime;
  }
  
  public function getErrorTime()
  {
    return $this->errorTime;
  }
}


class_alias(GoogleCloudApihubV1DependencyErrorDetail::class, 'Google_Service_APIhub_GoogleCloudApihubV1DependencyErrorDetail');
