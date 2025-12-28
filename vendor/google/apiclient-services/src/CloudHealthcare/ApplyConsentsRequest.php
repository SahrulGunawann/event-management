<?php


namespace Google\Service\CloudHealthcare;

class ApplyConsentsRequest extends \Google\Model
{
  protected $patientScopeType = PatientScope::class;
  protected $patientScopeDataType = '';
  protected $timeRangeType = TimeRange::class;
  protected $timeRangeDataType = '';
  
  public $validateOnly;

  
  public function setPatientScope(PatientScope $patientScope)
  {
    $this->patientScope = $patientScope;
  }
  
  public function getPatientScope()
  {
    return $this->patientScope;
  }
  
  public function setTimeRange(TimeRange $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(ApplyConsentsRequest::class, 'Google_Service_CloudHealthcare_ApplyConsentsRequest');
