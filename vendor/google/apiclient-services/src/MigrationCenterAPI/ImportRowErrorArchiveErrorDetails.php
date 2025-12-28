<?php


namespace Google\Service\MigrationCenterAPI;

class ImportRowErrorArchiveErrorDetails extends \Google\Model
{
  protected $csvErrorType = ImportRowErrorCsvErrorDetails::class;
  protected $csvErrorDataType = '';
  
  public $filePath;

  
  public function setCsvError(ImportRowErrorCsvErrorDetails $csvError)
  {
    $this->csvError = $csvError;
  }
  
  public function getCsvError()
  {
    return $this->csvError;
  }
  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
}


class_alias(ImportRowErrorArchiveErrorDetails::class, 'Google_Service_MigrationCenterAPI_ImportRowErrorArchiveErrorDetails');
