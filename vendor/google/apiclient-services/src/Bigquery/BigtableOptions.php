<?php


namespace Google\Service\Bigquery;

class BigtableOptions extends \Google\Collection
{
  protected $collection_key = 'columnFamilies';
  protected $columnFamiliesType = BigtableColumnFamily::class;
  protected $columnFamiliesDataType = 'array';
  
  public $ignoreUnspecifiedColumnFamilies;
  
  public $outputColumnFamiliesAsJson;
  
  public $readRowkeyAsString;

  
  public function setColumnFamilies($columnFamilies)
  {
    $this->columnFamilies = $columnFamilies;
  }
  
  public function getColumnFamilies()
  {
    return $this->columnFamilies;
  }
  
  public function setIgnoreUnspecifiedColumnFamilies($ignoreUnspecifiedColumnFamilies)
  {
    $this->ignoreUnspecifiedColumnFamilies = $ignoreUnspecifiedColumnFamilies;
  }
  
  public function getIgnoreUnspecifiedColumnFamilies()
  {
    return $this->ignoreUnspecifiedColumnFamilies;
  }
  
  public function setOutputColumnFamiliesAsJson($outputColumnFamiliesAsJson)
  {
    $this->outputColumnFamiliesAsJson = $outputColumnFamiliesAsJson;
  }
  
  public function getOutputColumnFamiliesAsJson()
  {
    return $this->outputColumnFamiliesAsJson;
  }
  
  public function setReadRowkeyAsString($readRowkeyAsString)
  {
    $this->readRowkeyAsString = $readRowkeyAsString;
  }
  
  public function getReadRowkeyAsString()
  {
    return $this->readRowkeyAsString;
  }
}


class_alias(BigtableOptions::class, 'Google_Service_Bigquery_BigtableOptions');
