<?php


namespace Google\Service\Dataform;

class CodeCompilationConfig extends \Google\Model
{
  
  public $assertionSchema;
  
  public $builtinAssertionNamePrefix;
  
  public $databaseSuffix;
  
  public $defaultDatabase;
  
  public $defaultLocation;
  protected $defaultNotebookRuntimeOptionsType = NotebookRuntimeOptions::class;
  protected $defaultNotebookRuntimeOptionsDataType = '';
  
  public $defaultSchema;
  
  public $schemaSuffix;
  
  public $tablePrefix;
  
  public $vars;

  
  public function setAssertionSchema($assertionSchema)
  {
    $this->assertionSchema = $assertionSchema;
  }
  
  public function getAssertionSchema()
  {
    return $this->assertionSchema;
  }
  
  public function setBuiltinAssertionNamePrefix($builtinAssertionNamePrefix)
  {
    $this->builtinAssertionNamePrefix = $builtinAssertionNamePrefix;
  }
  
  public function getBuiltinAssertionNamePrefix()
  {
    return $this->builtinAssertionNamePrefix;
  }
  
  public function setDatabaseSuffix($databaseSuffix)
  {
    $this->databaseSuffix = $databaseSuffix;
  }
  
  public function getDatabaseSuffix()
  {
    return $this->databaseSuffix;
  }
  
  public function setDefaultDatabase($defaultDatabase)
  {
    $this->defaultDatabase = $defaultDatabase;
  }
  
  public function getDefaultDatabase()
  {
    return $this->defaultDatabase;
  }
  
  public function setDefaultLocation($defaultLocation)
  {
    $this->defaultLocation = $defaultLocation;
  }
  
  public function getDefaultLocation()
  {
    return $this->defaultLocation;
  }
  
  public function setDefaultNotebookRuntimeOptions(NotebookRuntimeOptions $defaultNotebookRuntimeOptions)
  {
    $this->defaultNotebookRuntimeOptions = $defaultNotebookRuntimeOptions;
  }
  
  public function getDefaultNotebookRuntimeOptions()
  {
    return $this->defaultNotebookRuntimeOptions;
  }
  
  public function setDefaultSchema($defaultSchema)
  {
    $this->defaultSchema = $defaultSchema;
  }
  
  public function getDefaultSchema()
  {
    return $this->defaultSchema;
  }
  
  public function setSchemaSuffix($schemaSuffix)
  {
    $this->schemaSuffix = $schemaSuffix;
  }
  
  public function getSchemaSuffix()
  {
    return $this->schemaSuffix;
  }
  
  public function setTablePrefix($tablePrefix)
  {
    $this->tablePrefix = $tablePrefix;
  }
  
  public function getTablePrefix()
  {
    return $this->tablePrefix;
  }
  
  public function setVars($vars)
  {
    $this->vars = $vars;
  }
  
  public function getVars()
  {
    return $this->vars;
  }
}


class_alias(CodeCompilationConfig::class, 'Google_Service_Dataform_CodeCompilationConfig');
