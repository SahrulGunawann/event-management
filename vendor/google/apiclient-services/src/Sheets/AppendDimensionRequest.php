<?php


namespace Google\Service\Sheets;

class AppendDimensionRequest extends \Google\Model
{
  
  public const DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const DIMENSION_ROWS = 'ROWS';
  
  public const DIMENSION_COLUMNS = 'COLUMNS';
  
  public $dimension;
  
  public $length;
  
  public $sheetId;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(AppendDimensionRequest::class, 'Google_Service_Sheets_AppendDimensionRequest');
