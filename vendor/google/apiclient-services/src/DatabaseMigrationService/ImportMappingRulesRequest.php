<?php


namespace Google\Service\DatabaseMigrationService;

class ImportMappingRulesRequest extends \Google\Collection
{
  
  public const RULES_FORMAT_IMPORT_RULES_FILE_FORMAT_UNSPECIFIED = 'IMPORT_RULES_FILE_FORMAT_UNSPECIFIED';
  
  public const RULES_FORMAT_IMPORT_RULES_FILE_FORMAT_HARBOUR_BRIDGE_SESSION_FILE = 'IMPORT_RULES_FILE_FORMAT_HARBOUR_BRIDGE_SESSION_FILE';
  
  public const RULES_FORMAT_IMPORT_RULES_FILE_FORMAT_ORATOPG_CONFIG_FILE = 'IMPORT_RULES_FILE_FORMAT_ORATOPG_CONFIG_FILE';
  protected $collection_key = 'rulesFiles';
  
  public $autoCommit;
  protected $rulesFilesType = RulesFile::class;
  protected $rulesFilesDataType = 'array';
  
  public $rulesFormat;

  
  public function setAutoCommit($autoCommit)
  {
    $this->autoCommit = $autoCommit;
  }
  
  public function getAutoCommit()
  {
    return $this->autoCommit;
  }
  
  public function setRulesFiles($rulesFiles)
  {
    $this->rulesFiles = $rulesFiles;
  }
  
  public function getRulesFiles()
  {
    return $this->rulesFiles;
  }
  
  public function setRulesFormat($rulesFormat)
  {
    $this->rulesFormat = $rulesFormat;
  }
  
  public function getRulesFormat()
  {
    return $this->rulesFormat;
  }
}


class_alias(ImportMappingRulesRequest::class, 'Google_Service_DatabaseMigrationService_ImportMappingRulesRequest');
