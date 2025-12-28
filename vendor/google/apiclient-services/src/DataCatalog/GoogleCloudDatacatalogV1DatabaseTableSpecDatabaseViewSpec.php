<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DatabaseTableSpecDatabaseViewSpec extends \Google\Model
{
  
  public const VIEW_TYPE_VIEW_TYPE_UNSPECIFIED = 'VIEW_TYPE_UNSPECIFIED';
  
  public const VIEW_TYPE_STANDARD_VIEW = 'STANDARD_VIEW';
  
  public const VIEW_TYPE_MATERIALIZED_VIEW = 'MATERIALIZED_VIEW';
  
  public $baseTable;
  
  public $sqlQuery;
  
  public $viewType;

  
  public function setBaseTable($baseTable)
  {
    $this->baseTable = $baseTable;
  }
  
  public function getBaseTable()
  {
    return $this->baseTable;
  }
  
  public function setSqlQuery($sqlQuery)
  {
    $this->sqlQuery = $sqlQuery;
  }
  
  public function getSqlQuery()
  {
    return $this->sqlQuery;
  }
  
  public function setViewType($viewType)
  {
    $this->viewType = $viewType;
  }
  
  public function getViewType()
  {
    return $this->viewType;
  }
}


class_alias(GoogleCloudDatacatalogV1DatabaseTableSpecDatabaseViewSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DatabaseTableSpecDatabaseViewSpec');
