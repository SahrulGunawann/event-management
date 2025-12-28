<?php


namespace Google\Service\MigrationCenterAPI;

class FileValidationReport extends \Google\Collection
{
  protected $collection_key = 'rowErrors';
  protected $fileErrorsType = ImportError::class;
  protected $fileErrorsDataType = 'array';
  
  public $fileName;
  
  public $partialReport;
  protected $rowErrorsType = ImportRowError::class;
  protected $rowErrorsDataType = 'array';

  
  public function setFileErrors($fileErrors)
  {
    $this->fileErrors = $fileErrors;
  }
  
  public function getFileErrors()
  {
    return $this->fileErrors;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setPartialReport($partialReport)
  {
    $this->partialReport = $partialReport;
  }
  
  public function getPartialReport()
  {
    return $this->partialReport;
  }
  
  public function setRowErrors($rowErrors)
  {
    $this->rowErrors = $rowErrors;
  }
  
  public function getRowErrors()
  {
    return $this->rowErrors;
  }
}


class_alias(FileValidationReport::class, 'Google_Service_MigrationCenterAPI_FileValidationReport');
