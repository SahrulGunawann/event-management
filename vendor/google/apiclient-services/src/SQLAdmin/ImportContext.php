<?php


namespace Google\Service\SQLAdmin;

class ImportContext extends \Google\Model
{
  
  public const FILE_TYPE_SQL_FILE_TYPE_UNSPECIFIED = 'SQL_FILE_TYPE_UNSPECIFIED';
  
  public const FILE_TYPE_SQL = 'SQL';
  
  public const FILE_TYPE_CSV = 'CSV';
  public const FILE_TYPE_BAK = 'BAK';
  
  public const FILE_TYPE_TDE = 'TDE';
  protected $bakImportOptionsType = ImportContextBakImportOptions::class;
  protected $bakImportOptionsDataType = '';
  protected $csvImportOptionsType = ImportContextCsvImportOptions::class;
  protected $csvImportOptionsDataType = '';
  
  public $database;
  
  public $fileType;
  
  public $importUser;
  
  public $kind;
  protected $sqlImportOptionsType = ImportContextSqlImportOptions::class;
  protected $sqlImportOptionsDataType = '';
  protected $tdeImportOptionsType = ImportContextTdeImportOptions::class;
  protected $tdeImportOptionsDataType = '';
  
  public $uri;

  
  public function setBakImportOptions(ImportContextBakImportOptions $bakImportOptions)
  {
    $this->bakImportOptions = $bakImportOptions;
  }
  
  public function getBakImportOptions()
  {
    return $this->bakImportOptions;
  }
  
  public function setCsvImportOptions(ImportContextCsvImportOptions $csvImportOptions)
  {
    $this->csvImportOptions = $csvImportOptions;
  }
  
  public function getCsvImportOptions()
  {
    return $this->csvImportOptions;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
  
  public function setImportUser($importUser)
  {
    $this->importUser = $importUser;
  }
  
  public function getImportUser()
  {
    return $this->importUser;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSqlImportOptions(ImportContextSqlImportOptions $sqlImportOptions)
  {
    $this->sqlImportOptions = $sqlImportOptions;
  }
  
  public function getSqlImportOptions()
  {
    return $this->sqlImportOptions;
  }
  
  public function setTdeImportOptions(ImportContextTdeImportOptions $tdeImportOptions)
  {
    $this->tdeImportOptions = $tdeImportOptions;
  }
  
  public function getTdeImportOptions()
  {
    return $this->tdeImportOptions;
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


class_alias(ImportContext::class, 'Google_Service_SQLAdmin_ImportContext');
