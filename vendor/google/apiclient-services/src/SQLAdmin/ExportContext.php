<?php


namespace Google\Service\SQLAdmin;

class ExportContext extends \Google\Collection
{
  
  public const FILE_TYPE_SQL_FILE_TYPE_UNSPECIFIED = 'SQL_FILE_TYPE_UNSPECIFIED';
  
  public const FILE_TYPE_SQL = 'SQL';
  
  public const FILE_TYPE_CSV = 'CSV';
  public const FILE_TYPE_BAK = 'BAK';
  
  public const FILE_TYPE_TDE = 'TDE';
  protected $collection_key = 'databases';
  protected $bakExportOptionsType = ExportContextBakExportOptions::class;
  protected $bakExportOptionsDataType = '';
  protected $csvExportOptionsType = ExportContextCsvExportOptions::class;
  protected $csvExportOptionsDataType = '';
  
  public $databases;
  
  public $fileType;
  
  public $kind;
  
  public $offload;
  protected $sqlExportOptionsType = ExportContextSqlExportOptions::class;
  protected $sqlExportOptionsDataType = '';
  protected $tdeExportOptionsType = ExportContextTdeExportOptions::class;
  protected $tdeExportOptionsDataType = '';
  
  public $uri;

  
  public function setBakExportOptions(ExportContextBakExportOptions $bakExportOptions)
  {
    $this->bakExportOptions = $bakExportOptions;
  }
  
  public function getBakExportOptions()
  {
    return $this->bakExportOptions;
  }
  
  public function setCsvExportOptions(ExportContextCsvExportOptions $csvExportOptions)
  {
    $this->csvExportOptions = $csvExportOptions;
  }
  
  public function getCsvExportOptions()
  {
    return $this->csvExportOptions;
  }
  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
  }
  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOffload($offload)
  {
    $this->offload = $offload;
  }
  
  public function getOffload()
  {
    return $this->offload;
  }
  
  public function setSqlExportOptions(ExportContextSqlExportOptions $sqlExportOptions)
  {
    $this->sqlExportOptions = $sqlExportOptions;
  }
  
  public function getSqlExportOptions()
  {
    return $this->sqlExportOptions;
  }
  
  public function setTdeExportOptions(ExportContextTdeExportOptions $tdeExportOptions)
  {
    $this->tdeExportOptions = $tdeExportOptions;
  }
  
  public function getTdeExportOptions()
  {
    return $this->tdeExportOptions;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ExportContext::class, 'Google_Service_SQLAdmin_ExportContext');
