<?php


namespace Google\Service\Dataform;

class ActionSqlDefinition extends \Google\Model
{
  protected $errorTableType = ActionErrorTable::class;
  protected $errorTableDataType = '';
  protected $loadConfigType = ActionLoadConfig::class;
  protected $loadConfigDataType = '';
  
  public $query;

  
  public function setErrorTable(ActionErrorTable $errorTable)
  {
    $this->errorTable = $errorTable;
  }
  
  public function getErrorTable()
  {
    return $this->errorTable;
  }
  
  public function setLoadConfig(ActionLoadConfig $loadConfig)
  {
    $this->loadConfig = $loadConfig;
  }
  
  public function getLoadConfig()
  {
    return $this->loadConfig;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(ActionSqlDefinition::class, 'Google_Service_Dataform_ActionSqlDefinition');
