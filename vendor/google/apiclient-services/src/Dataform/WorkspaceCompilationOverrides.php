<?php


namespace Google\Service\Dataform;

class WorkspaceCompilationOverrides extends \Google\Model
{
  
  public $defaultDatabase;
  
  public $schemaSuffix;
  
  public $tablePrefix;

  
  public function setDefaultDatabase($defaultDatabase)
  {
    $this->defaultDatabase = $defaultDatabase;
  }
  
  public function getDefaultDatabase()
  {
    return $this->defaultDatabase;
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
}


class_alias(WorkspaceCompilationOverrides::class, 'Google_Service_Dataform_WorkspaceCompilationOverrides');
