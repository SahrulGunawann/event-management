<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1UpdateServiceRequest extends \Google\Model
{
  protected $serviceType = GoogleFirebaseAppcheckV1Service::class;
  protected $serviceDataType = '';
  
  public $updateMask;

  
  public function setService(GoogleFirebaseAppcheckV1Service $service)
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


class_alias(GoogleFirebaseAppcheckV1UpdateServiceRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1UpdateServiceRequest');
