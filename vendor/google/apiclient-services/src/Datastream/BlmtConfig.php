<?php


namespace Google\Service\Datastream;

class BlmtConfig extends \Google\Model
{
  
  public const FILE_FORMAT_FILE_FORMAT_UNSPECIFIED = 'FILE_FORMAT_UNSPECIFIED';
  
  public const FILE_FORMAT_PARQUET = 'PARQUET';
  
  public const TABLE_FORMAT_TABLE_FORMAT_UNSPECIFIED = 'TABLE_FORMAT_UNSPECIFIED';
  
  public const TABLE_FORMAT_ICEBERG = 'ICEBERG';
  
  public $bucket;
  
  public $connectionName;
  
  public $fileFormat;
  
  public $rootPath;
  
  public $tableFormat;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setConnectionName($connectionName)
  {
    $this->connectionName = $connectionName;
  }
  
  public function getConnectionName()
  {
    return $this->connectionName;
  }
  
  public function setFileFormat($fileFormat)
  {
    $this->fileFormat = $fileFormat;
  }
  
  public function getFileFormat()
  {
    return $this->fileFormat;
  }
  
  public function setRootPath($rootPath)
  {
    $this->rootPath = $rootPath;
  }
  
  public function getRootPath()
  {
    return $this->rootPath;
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


class_alias(BlmtConfig::class, 'Google_Service_Datastream_BlmtConfig');
