<?php


namespace Google\Service\Datastream;

class BigQueryClustering extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $columns;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
}


class_alias(BigQueryClustering::class, 'Google_Service_Datastream_BigQueryClustering');
