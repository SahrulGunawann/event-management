<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ImportEntriesMetadata extends \Google\Collection
{
  
  public const STATE_IMPORT_STATE_UNSPECIFIED = 'IMPORT_STATE_UNSPECIFIED';
  
  public const STATE_IMPORT_QUEUED = 'IMPORT_QUEUED';
  
  public const STATE_IMPORT_IN_PROGRESS = 'IMPORT_IN_PROGRESS';
  
  public const STATE_IMPORT_DONE = 'IMPORT_DONE';
  
  public const STATE_IMPORT_OBSOLETE = 'IMPORT_OBSOLETE';
  protected $collection_key = 'errors';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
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


class_alias(GoogleCloudDatacatalogV1ImportEntriesMetadata::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ImportEntriesMetadata');
