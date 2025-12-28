<?php


namespace Google\Service\DatabaseMigrationService;

class SourceNumericFilter extends \Google\Model
{
  
  public const NUMERIC_FILTER_OPTION_NUMERIC_FILTER_OPTION_UNSPECIFIED = 'NUMERIC_FILTER_OPTION_UNSPECIFIED';
  
  public const NUMERIC_FILTER_OPTION_NUMERIC_FILTER_OPTION_ALL = 'NUMERIC_FILTER_OPTION_ALL';
  
  public const NUMERIC_FILTER_OPTION_NUMERIC_FILTER_OPTION_LIMIT = 'NUMERIC_FILTER_OPTION_LIMIT';
  
  public const NUMERIC_FILTER_OPTION_NUMERIC_FILTER_OPTION_LIMITLESS = 'NUMERIC_FILTER_OPTION_LIMITLESS';
  
  public $numericFilterOption;
  
  public $sourceMaxPrecisionFilter;
  
  public $sourceMaxScaleFilter;
  
  public $sourceMinPrecisionFilter;
  
  public $sourceMinScaleFilter;

  
  public function setNumericFilterOption($numericFilterOption)
  {
    $this->numericFilterOption = $numericFilterOption;
  }
  
  public function getNumericFilterOption()
  {
    return $this->numericFilterOption;
  }
  
  public function setSourceMaxPrecisionFilter($sourceMaxPrecisionFilter)
  {
    $this->sourceMaxPrecisionFilter = $sourceMaxPrecisionFilter;
  }
  
  public function getSourceMaxPrecisionFilter()
  {
    return $this->sourceMaxPrecisionFilter;
  }
  
  public function setSourceMaxScaleFilter($sourceMaxScaleFilter)
  {
    $this->sourceMaxScaleFilter = $sourceMaxScaleFilter;
  }
  
  public function getSourceMaxScaleFilter()
  {
    return $this->sourceMaxScaleFilter;
  }
  
  public function setSourceMinPrecisionFilter($sourceMinPrecisionFilter)
  {
    $this->sourceMinPrecisionFilter = $sourceMinPrecisionFilter;
  }
  
  public function getSourceMinPrecisionFilter()
  {
    return $this->sourceMinPrecisionFilter;
  }
  
  public function setSourceMinScaleFilter($sourceMinScaleFilter)
  {
    $this->sourceMinScaleFilter = $sourceMinScaleFilter;
  }
  
  public function getSourceMinScaleFilter()
  {
    return $this->sourceMinScaleFilter;
  }
}


class_alias(SourceNumericFilter::class, 'Google_Service_DatabaseMigrationService_SourceNumericFilter');
