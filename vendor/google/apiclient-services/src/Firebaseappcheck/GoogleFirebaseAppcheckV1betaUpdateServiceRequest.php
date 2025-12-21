<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaUpdateServiceRequest extends \Google\Model
{
  protected $serviceType = GoogleFirebaseAppcheckV1betaService::class;
  protected $serviceDataType = '';
  
  public $updateMask;

  
  public function setService(GoogleFirebaseAppcheckV1betaService $service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaUpdateServiceRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaUpdateServiceRequest');
