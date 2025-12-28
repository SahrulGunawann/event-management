<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSColumnSpecForecastingMetadata extends \Google\Model
{
  
  public const COLUMN_TYPE_COLUMN_TYPE_UNSPECIFIED = 'COLUMN_TYPE_UNSPECIFIED';
  
  public const COLUMN_TYPE_KEY = 'KEY';
  
  public const COLUMN_TYPE_KEY_METADATA = 'KEY_METADATA';
  
  public const COLUMN_TYPE_TIME_SERIES_AVAILABLE_PAST_ONLY = 'TIME_SERIES_AVAILABLE_PAST_ONLY';
  
  public const COLUMN_TYPE_TIME_SERIES_AVAILABLE_PAST_AND_FUTURE = 'TIME_SERIES_AVAILABLE_PAST_AND_FUTURE';
  
  public $columnType;

  
  public function setColumnType($columnType)
  {
    $this->columnType = $columnType;
  }
  
  public function getColumnType()
  {
    return $this->columnType;
  }
}


class_alias(XPSColumnSpecForecastingMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSColumnSpecForecastingMetadata');
