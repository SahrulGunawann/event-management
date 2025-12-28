<?php


namespace Google\Service\MigrationCenterAPI;

class ImportRowErrorCsvErrorDetails extends \Google\Model
{
  
  public $rowNumber;

  
  public function setRowNumber($rowNumber)
  {
    $this->rowNumber = $rowNumber;
  }
  
  public function getRowNumber()
  {
    return $this->rowNumber;
  }
}


class_alias(ImportRowErrorCsvErrorDetails::class, 'Google_Service_MigrationCenterAPI_ImportRowErrorCsvErrorDetails');
