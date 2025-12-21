<?php


namespace Google\Service\Backupdr;

class ListDataSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dataSourcesType = DataSource::class;
  protected $dataSourcesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDataSources($dataSources)
  {
    $this->dataSources = $dataSources;
  }
  
  public function getDataSources()
  {
    return $this->dataSources;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDataSourcesResponse::class, 'Google_Service_Backupdr_ListDataSourcesResponse');
