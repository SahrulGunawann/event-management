<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ImportClusterRequest extends \Google\Model
{
  protected $csvImportOptionsType = CsvImportOptions::class;
  protected $csvImportOptionsDataType = '';
  
  public $database;
  
  public $gcsUri;
  protected $sqlImportOptionsType = SqlImportOptions::class;
  protected $sqlImportOptionsDataType = '';
  
  public $user;

  
  public function setCsvImportOptions(CsvImportOptions $csvImportOptions)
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
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setSqlImportOptions(SqlImportOptions $sqlImportOptions)
  {
    $this->sqlImportOptions = $sqlImportOptions;
  }
  
  public function getSqlImportOptions()
  {
    return $this->sqlImportOptions;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(ImportClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_ImportClusterRequest');
