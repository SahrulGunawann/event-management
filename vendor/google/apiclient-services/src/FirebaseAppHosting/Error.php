<?php


namespace Google\Service\FirebaseAppHosting;

class Error extends \Google\Model
{
  
  public const ERROR_SOURCE_ERROR_SOURCE_UNSPECIFIED = 'ERROR_SOURCE_UNSPECIFIED';
  
  public const ERROR_SOURCE_CLOUD_BUILD = 'CLOUD_BUILD';
  
  public const ERROR_SOURCE_CLOUD_RUN = 'CLOUD_RUN';
  
  public $cloudResource;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $errorSource;

  
  public function setCloudResource($cloudResource)
  {
    $this->cloudResource = $cloudResource;
  }
  
  public function getCloudResource()
  {
    return $this->cloudResource;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setErrorSource($errorSource)
  {
    $this->errorSource = $errorSource;
  }
  
  public function getErrorSource()
  {
    return $this->errorSource;
  }
}


class_alias(Error::class, 'Google_Service_FirebaseAppHosting_Error');
