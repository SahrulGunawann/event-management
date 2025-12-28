<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsVersioningV1mainWorkloadSaaEnrollmentResponse extends \Google\Collection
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


class_alias(GoogleCloudAssuredworkloadsVersioningV1mainWorkloadSaaEnrollmentResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsVersioningV1mainWorkloadSaaEnrollmentResponse');
