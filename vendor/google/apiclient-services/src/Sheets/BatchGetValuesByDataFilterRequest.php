<?php


namespace Google\Service\Sheets;

class BatchGetValuesByDataFilterRequest extends \Google\Collection
{
  
  public const DATE_TIME_RENDER_OPTION_SERIAL_NUMBER = 'SERIAL_NUMBER';
  
  public const DATE_TIME_RENDER_OPTION_FORMATTED_STRING = 'FORMATTED_STRING';
  
  public const MAJOR_DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const MAJOR_DIMENSION_ROWS = 'ROWS';
  
  public const MAJOR_DIMENSION_COLUMNS = 'COLUMNS';
  
  public const VALUE_RENDER_OPTION_FORMATTED_VALUE = 'FORMATTED_VALUE';
  
  public const VALUE_RENDER_OPTION_UNFORMATTED_VALUE = 'UNFORMATTED_VALUE';
  
  public const VALUE_RENDER_OPTION_FORMULA = 'FORMULA';
  protected $collection_key = 'dataFilters';
  protected $dataFiltersType = DataFilter::class;
  protected $dataFiltersDataType = 'array';
  
  public $dateTimeRenderOption;
  
  public $majorDimension;
  
  public $valueRenderOption;

  
  public function setDataFilters($dataFilters)
  {
    $this->dataFilters = $dataFilters;
  }
  
  public function getDataFilters()
  {
    return $this->dataFilters;
  }
  
  public function setDateTimeRenderOption($dateTimeRenderOption)
  {
    $this->dateTimeRenderOption = $dateTimeRenderOption;
  }
  
  public function getDateTimeRenderOption()
  {
    return $this->dateTimeRenderOption;
  }
  
  public function setMajorDimension($majorDimension)
  {
    $this->majorDimension = $majorDimension;
  }
  
  public function getMajorDimension()
  {
    return $this->majorDimension;
  }
  
  public function setValueRenderOption($valueRenderOption)
  {
    $this->valueRenderOption = $valueRenderOption;
  }
  
  public function getValueRenderOption()
  {
    return $this->valueRenderOption;
  }
}


class_alias(BatchGetValuesByDataFilterRequest::class, 'Google_Service_Sheets_BatchGetValuesByDataFilterRequest');
