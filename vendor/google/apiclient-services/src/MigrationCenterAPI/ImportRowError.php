<?php


namespace Google\Service\MigrationCenterAPI;

class ImportRowError extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $archiveErrorType = ImportRowErrorArchiveErrorDetails::class;
  protected $archiveErrorDataType = '';
  
  public $assetTitle;
  protected $csvErrorType = ImportRowErrorCsvErrorDetails::class;
  protected $csvErrorDataType = '';
  protected $errorsType = ImportError::class;
  protected $errorsDataType = 'array';
  
  public $rowNumber;
  
  public $vmName;
  
  public $vmUuid;
  protected $xlsxErrorType = ImportRowErrorXlsxErrorDetails::class;
  protected $xlsxErrorDataType = '';

  
  public function setArchiveError(ImportRowErrorArchiveErrorDetails $archiveError)
  {
    $this->archiveError = $archiveError;
  }
  
  public function getArchiveError()
  {
    return $this->archiveError;
  }
  
  public function setAssetTitle($assetTitle)
  {
    $this->assetTitle = $assetTitle;
  }
  
  public function getAssetTitle()
  {
    return $this->assetTitle;
  }
  
  public function setCsvError(ImportRowErrorCsvErrorDetails $csvError)
  {
    $this->csvError = $csvError;
  }
  
  public function getCsvError()
  {
    return $this->csvError;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setRowNumber($rowNumber)
  {
    $this->rowNumber = $rowNumber;
  }
  
  public function getRowNumber()
  {
    return $this->rowNumber;
  }
  
  public function setVmName($vmName)
  {
    $this->vmName = $vmName;
  }
  
  public function getVmName()
  {
    return $this->vmName;
  }
  
  public function setVmUuid($vmUuid)
  {
    $this->vmUuid = $vmUuid;
  }
  
  public function getVmUuid()
  {
    return $this->vmUuid;
  }
  
  public function setXlsxError(ImportRowErrorXlsxErrorDetails $xlsxError)
  {
    $this->xlsxError = $xlsxError;
  }
  
  public function getXlsxError()
  {
    return $this->xlsxError;
  }
}


class_alias(ImportRowError::class, 'Google_Service_MigrationCenterAPI_ImportRowError');
