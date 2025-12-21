<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadWorkloadOptions extends \Google\Model
{
  
  public const KAJ_ENROLLMENT_TYPE_KAJ_ENROLLMENT_TYPE_UNSPECIFIED = 'KAJ_ENROLLMENT_TYPE_UNSPECIFIED';
  
  public const KAJ_ENROLLMENT_TYPE_KEY_ACCESS_TRANSPARENCY_OFF = 'KEY_ACCESS_TRANSPARENCY_OFF';
  
  public $kajEnrollmentType;

  
  public function setKajEnrollmentType($kajEnrollmentType)
  {
    $this->kajEnrollmentType = $kajEnrollmentType;
  }
  
  public function getKajEnrollmentType()
  {
    return $this->kajEnrollmentType;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1WorkloadWorkloadOptions::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadWorkloadOptions');
