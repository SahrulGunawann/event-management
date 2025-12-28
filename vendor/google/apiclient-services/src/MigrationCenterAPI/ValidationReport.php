<?php


namespace Google\Service\MigrationCenterAPI;

class ValidationReport extends \Google\Collection
{
  protected $collection_key = 'jobErrors';
  protected $fileValidationsType = FileValidationReport::class;
  protected $fileValidationsDataType = 'array';
  protected $jobErrorsType = ImportError::class;
  protected $jobErrorsDataType = 'array';

  
  public function setFileValidations($fileValidations)
  {
    $this->fileValidations = $fileValidations;
  }
  
  public function getFileValidations()
  {
    return $this->fileValidations;
  }
  
  public function setJobErrors($jobErrors)
  {
    $this->jobErrors = $jobErrors;
  }
  
  public function getJobErrors()
  {
    return $this->jobErrors;
  }
}


class_alias(ValidationReport::class, 'Google_Service_MigrationCenterAPI_ValidationReport');
