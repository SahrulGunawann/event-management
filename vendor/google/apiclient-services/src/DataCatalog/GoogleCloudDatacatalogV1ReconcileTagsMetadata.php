<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ReconcileTagsMetadata extends \Google\Model
{
  
  public const STATE_RECONCILIATION_STATE_UNSPECIFIED = 'RECONCILIATION_STATE_UNSPECIFIED';
  
  public const STATE_RECONCILIATION_QUEUED = 'RECONCILIATION_QUEUED';
  
  public const STATE_RECONCILIATION_IN_PROGRESS = 'RECONCILIATION_IN_PROGRESS';
  
  public const STATE_RECONCILIATION_DONE = 'RECONCILIATION_DONE';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'map';
  
  public $state;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDatacatalogV1ReconcileTagsMetadata::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ReconcileTagsMetadata');
