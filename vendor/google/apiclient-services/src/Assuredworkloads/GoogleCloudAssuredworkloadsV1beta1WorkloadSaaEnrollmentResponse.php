<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1beta1WorkloadSaaEnrollmentResponse extends \Google\Collection
{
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


class_alias(GoogleCloudAssuredworkloadsV1beta1WorkloadSaaEnrollmentResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1beta1WorkloadSaaEnrollmentResponse');
