<?php


namespace Google\Service\Compute;

class InstancesBulkInsertOperationMetadata extends \Google\Model
{
  protected $perLocationStatusType = BulkInsertOperationStatus::class;
  protected $perLocationStatusDataType = 'map';

  
  public function setPerLocationStatus($perLocationStatus)
  {
    $this->perLocationStatus = $perLocationStatus;
  }
  
  public function getPerLocationStatus()
  {
    return $this->perLocationStatus;
  }
}


class_alias(InstancesBulkInsertOperationMetadata::class, 'Google_Service_Compute_InstancesBulkInsertOperationMetadata');
