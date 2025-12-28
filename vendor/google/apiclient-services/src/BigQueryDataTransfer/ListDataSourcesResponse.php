<?php


namespace Google\Service\BigQueryDataTransfer;

class ListDataSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'dataSources';
  protected $dataSourcesType = DataSource::class;
  protected $dataSourcesDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListDataSourcesResponse::class, 'Google_Service_BigQueryDataTransfer_ListDataSourcesResponse');
