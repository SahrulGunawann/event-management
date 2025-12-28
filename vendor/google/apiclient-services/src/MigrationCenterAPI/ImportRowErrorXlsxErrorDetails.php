<?php


namespace Google\Service\MigrationCenterAPI;

class ImportRowErrorXlsxErrorDetails extends \Google\Model
{
  
  public $rowNumber;
  
  public $sheet;

  
  public function setRowNumber($rowNumber)
  {
    $this->rowNumber = $rowNumber;
  }
  
  public function getRowNumber()
  {
    return $this->rowNumber;
  }
  
  public function setSheet($sheet)
  {
    $this->sheet = $sheet;
  }
  
  public function getSheet()
  {
    return $this->sheet;
  }
}


class_alias(ImportRowErrorXlsxErrorDetails::class, 'Google_Service_MigrationCenterAPI_ImportRowErrorXlsxErrorDetails');
