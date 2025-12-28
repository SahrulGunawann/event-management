<?php


namespace Google\Service\Compute;

class InstanceManagedByIgmError extends \Google\Model
{
  protected $errorType = InstanceManagedByIgmErrorManagedInstanceError::class;
  protected $errorDataType = '';
  protected $instanceActionDetailsType = InstanceManagedByIgmErrorInstanceActionDetails::class;
  protected $instanceActionDetailsDataType = '';
  
  public $timestamp;

  
  public function setError(InstanceManagedByIgmErrorManagedInstanceError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setInstanceActionDetails(InstanceManagedByIgmErrorInstanceActionDetails $instanceActionDetails)
  {
    $this->instanceActionDetails = $instanceActionDetails;
  }
  
  public function getInstanceActionDetails()
  {
    return $this->instanceActionDetails;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(InstanceManagedByIgmError::class, 'Google_Service_Compute_InstanceManagedByIgmError');
