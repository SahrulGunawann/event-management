<?php


namespace Google\Service\WorkloadManager;

class OpenShiftValidation extends \Google\Model
{
  
  public $clusterId;
  
  public $validationDetails;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setValidationDetails($validationDetails)
  {
    $this->validationDetails = $validationDetails;
  }
  
  public function getValidationDetails()
  {
    return $this->validationDetails;
  }
}


class_alias(OpenShiftValidation::class, 'Google_Service_WorkloadManager_OpenShiftValidation');
