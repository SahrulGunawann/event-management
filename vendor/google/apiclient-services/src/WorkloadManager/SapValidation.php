<?php


namespace Google\Service\WorkloadManager;

class SapValidation extends \Google\Collection
{
  protected $collection_key = 'validationDetails';
  
  public $projectId;
  protected $validationDetailsType = SapValidationValidationDetail::class;
  protected $validationDetailsDataType = 'array';
  
  public $zone;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setValidationDetails($validationDetails)
  {
    $this->validationDetails = $validationDetails;
  }
  
  public function getValidationDetails()
  {
    return $this->validationDetails;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(SapValidation::class, 'Google_Service_WorkloadManager_SapValidation');
