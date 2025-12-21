<?php


namespace Google\Service\CloudHealthcare;

class PatientScope extends \Google\Collection
{
  protected $collection_key = 'patientIds';
  
  public $patientIds;

  
  public function setPatientIds($patientIds)
  {
    $this->patientIds = $patientIds;
  }
  
  public function getPatientIds()
  {
    return $this->patientIds;
  }
}


class_alias(PatientScope::class, 'Google_Service_CloudHealthcare_PatientScope');
