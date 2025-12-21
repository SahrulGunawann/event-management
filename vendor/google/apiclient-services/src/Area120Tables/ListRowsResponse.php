<?php


namespace Google\Service\Area120Tables;

class ListRowsResponse extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $nextPageToken;
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(ListRowsResponse::class, 'Google_Service_Area120Tables_ListRowsResponse');
