<?php


namespace Google\Service\Dataform;

class SqlDefinition extends \Google\Model
{
  protected $errorTableType = ErrorTable::class;
  protected $errorTableDataType = '';
  protected $loadType = LoadConfig::class;
  protected $loadDataType = '';
  
  public $query;

  
  public function setErrorTable(ErrorTable $errorTable)
  {
    $this->errorTable = $errorTable;
  }
  
  public function getErrorTable()
  {
    return $this->errorTable;
  }
  
  public function setLoad(LoadConfig $load)
  {
    $this->load = $load;
  }
  
  public function getLoad()
  {
    return $this->load;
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


class_alias(SqlDefinition::class, 'Google_Service_Dataform_SqlDefinition');
