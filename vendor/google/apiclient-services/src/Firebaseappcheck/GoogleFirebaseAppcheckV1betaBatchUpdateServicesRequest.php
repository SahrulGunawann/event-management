<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaBatchUpdateServicesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleFirebaseAppcheckV1betaUpdateServiceRequest::class;
  protected $requestsDataType = 'array';
  
  public $updateMask;

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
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


class_alias(GoogleFirebaseAppcheckV1betaBatchUpdateServicesRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaBatchUpdateServicesRequest');
