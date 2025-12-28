<?php


namespace Google\Service\Fitness;

class ListDataSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'dataSource';
  protected $dataSourceType = DataSource::class;
  protected $dataSourceDataType = 'array';

  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
}


class_alias(ListDataSourcesResponse::class, 'Google_Service_Fitness_ListDataSourcesResponse');
