<?php


namespace Google\Service\Sheets;

class DimensionRange extends \Google\Model
{
  
  public const DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const DIMENSION_ROWS = 'ROWS';
  
  public const DIMENSION_COLUMNS = 'COLUMNS';
  
  public $dimension;
  
  public $endIndex;
  
  public $sheetId;
  
  public $startIndex;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(DimensionRange::class, 'Google_Service_Sheets_DimensionRange');
