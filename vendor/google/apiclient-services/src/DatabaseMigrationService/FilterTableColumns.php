<?php


namespace Google\Service\DatabaseMigrationService;

class FilterTableColumns extends \Google\Collection
{
  protected $collection_key = 'includeColumns';
  
  public $excludeColumns;
  
  public $includeColumns;

  
  public function setExcludeColumns($excludeColumns)
  {
    $this->excludeColumns = $excludeColumns;
  }
  
  public function getExcludeColumns()
  {
    return $this->excludeColumns;
  }
  
  public function setIncludeColumns($includeColumns)
  {
    $this->includeColumns = $includeColumns;
  }
  
  public function getIncludeColumns()
  {
    return $this->includeColumns;
  }
}


class_alias(FilterTableColumns::class, 'Google_Service_DatabaseMigrationService_FilterTableColumns');
