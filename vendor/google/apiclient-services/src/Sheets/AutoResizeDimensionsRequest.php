<?php


namespace Google\Service\Sheets;

class AutoResizeDimensionsRequest extends \Google\Model
{
  protected $dataSourceSheetDimensionsType = DataSourceSheetDimensionRange::class;
  protected $dataSourceSheetDimensionsDataType = '';
  protected $dimensionsType = DimensionRange::class;
  protected $dimensionsDataType = '';

  
  public function setDataSourceSheetDimensions(DataSourceSheetDimensionRange $dataSourceSheetDimensions)
  {
    $this->dataSourceSheetDimensions = $dataSourceSheetDimensions;
  }
  
  public function getDataSourceSheetDimensions()
  {
    return $this->dataSourceSheetDimensions;
  }
  
  public function setDimensions(DimensionRange $dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
}


class_alias(AutoResizeDimensionsRequest::class, 'Google_Service_Sheets_AutoResizeDimensionsRequest');
