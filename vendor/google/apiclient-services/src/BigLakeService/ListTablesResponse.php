<?php


namespace Google\Service\BigLakeService;

class ListTablesResponse extends \Google\Collection
{
  protected $collection_key = 'tables';
  
  public $nextPageToken;
  protected $tablesType = Table::class;
  protected $tablesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(ListTablesResponse::class, 'Google_Service_BigLakeService_ListTablesResponse');
