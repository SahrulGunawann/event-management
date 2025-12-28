<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadSaaEnrollmentResponse extends \Google\Collection
{
  
  public const SETUP_STATUS_SETUP_STATE_UNSPECIFIED = 'SETUP_STATE_UNSPECIFIED';
  
  public const SETUP_STATUS_STATUS_PENDING = 'STATUS_PENDING';
  
  public const SETUP_STATUS_STATUS_COMPLETE = 'STATUS_COMPLETE';
  protected $collection_key = 'setupErrors';
  
  public $setupErrors;
  
  public $setupStatus;

  
  public function setSetupErrors($setupErrors)
  {
    $this->setupErrors = $setupErrors;
  }
  
  public function getSetupErrors()
  {
    return $this->setupErrors;
  }
  
  public function setSetupStatus($setupStatus)
  {
    $this->setupStatus = $setupStatus;
  }
  
  public function getSetupStatus()
  {
    return $this->setupStatus;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1WorkloadSaaEnrollmentResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadSaaEnrollmentResponse');
