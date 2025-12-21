<?php


namespace Google\Service\Sheets;

class BigQueryDataSourceSpec extends \Google\Model
{
  
  public $projectId;
  protected $querySpecType = BigQueryQuerySpec::class;
  protected $querySpecDataType = '';
  protected $tableSpecType = BigQueryTableSpec::class;
  protected $tableSpecDataType = '';

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setQuerySpec(BigQueryQuerySpec $querySpec)
  {
    $this->querySpec = $querySpec;
  }
  
  public function getQuerySpec()
  {
    return $this->querySpec;
  }
  
  public function setTableSpec(BigQueryTableSpec $tableSpec)
  {
    $this->tableSpec = $tableSpec;
  }
  
  public function getTableSpec()
  {
    return $this->tableSpec;
  }
}


class_alias(BigQueryDataSourceSpec::class, 'Google_Service_Sheets_BigQueryDataSourceSpec');
