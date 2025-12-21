<?php


namespace Google\Service\Sheets;

class DeveloperMetadataLocation extends \Google\Model
{
  
  public const LOCATION_TYPE_DEVELOPER_METADATA_LOCATION_TYPE_UNSPECIFIED = 'DEVELOPER_METADATA_LOCATION_TYPE_UNSPECIFIED';
  
  public const LOCATION_TYPE_ROW = 'ROW';
  
  public const LOCATION_TYPE_COLUMN = 'COLUMN';
  
  public const LOCATION_TYPE_SHEET = 'SHEET';
  
  public const LOCATION_TYPE_SPREADSHEET = 'SPREADSHEET';
  protected $dimensionRangeType = DimensionRange::class;
  protected $dimensionRangeDataType = '';
  
  public $locationType;
  
  public $sheetId;
  
  public $spreadsheet;

  
  public function setDimensionRange(DimensionRange $dimensionRange)
  {
    $this->dimensionRange = $dimensionRange;
  }
  
  public function getDimensionRange()
  {
    return $this->dimensionRange;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
  
  public function setSpreadsheet($spreadsheet)
  {
    $this->spreadsheet = $spreadsheet;
  }
  
  public function getSpreadsheet()
  {
    return $this->spreadsheet;
  }
}


class_alias(DeveloperMetadataLocation::class, 'Google_Service_Sheets_DeveloperMetadataLocation');
