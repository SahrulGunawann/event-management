<?php


namespace Google\Service\Bigquery;

class BigLakeConfiguration extends \Google\Model
{
  
  public const FILE_FORMAT_FILE_FORMAT_UNSPECIFIED = 'FILE_FORMAT_UNSPECIFIED';
  
  public const FILE_FORMAT_PARQUET = 'PARQUET';
  
  public const TABLE_FORMAT_TABLE_FORMAT_UNSPECIFIED = 'TABLE_FORMAT_UNSPECIFIED';
  
  public const TABLE_FORMAT_ICEBERG = 'ICEBERG';
  
  public $connectionId;
  
  public $fileFormat;
  
  public $storageUri;
  
  public $tableFormat;

  
  public function setConnectionId($connectionId)
  {
    $this->connectionId = $connectionId;
  }
  
  public function getConnectionId()
  {
    return $this->connectionId;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
  
  public function setStorageUri($storageUri)
  {
    $this->storageUri = $storageUri;
  }
  
  public function getStorageUri()
  {
    return $this->storageUri;
  }
  
  public function setTableFormat($tableFormat)
  {
    $this->tableFormat = $tableFormat;
  }
  
  public function getTableFormat()
  {
    return $this->tableFormat;
  }
}


class_alias(BigLakeConfiguration::class, 'Google_Service_Bigquery_BigLakeConfiguration');
