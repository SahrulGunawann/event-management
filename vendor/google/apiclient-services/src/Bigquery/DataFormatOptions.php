<?php


namespace Google\Service\Bigquery;

class DataFormatOptions extends \Google\Model
{
  
  public const TIMESTAMP_OUTPUT_FORMAT_TIMESTAMP_OUTPUT_FORMAT_UNSPECIFIED = 'TIMESTAMP_OUTPUT_FORMAT_UNSPECIFIED';
  
  public const TIMESTAMP_OUTPUT_FORMAT_FLOAT64 = 'FLOAT64';
  
  public const TIMESTAMP_OUTPUT_FORMAT_INT64 = 'INT64';
  
  public const TIMESTAMP_OUTPUT_FORMAT_ISO8601_STRING = 'ISO8601_STRING';
  
  public $timestampOutputFormat;
  
  public $useInt64Timestamp;

  
  public function setTimestampOutputFormat($timestampOutputFormat)
  {
    $this->timestampOutputFormat = $timestampOutputFormat;
  }
  
  public function getTimestampOutputFormat()
  {
    return $this->timestampOutputFormat;
  }
  
  public function setUseInt64Timestamp($useInt64Timestamp)
  {
    $this->useInt64Timestamp = $useInt64Timestamp;
  }
  
  public function getUseInt64Timestamp()
  {
    return $this->useInt64Timestamp;
  }
}


class_alias(DataFormatOptions::class, 'Google_Service_Bigquery_DataFormatOptions');
