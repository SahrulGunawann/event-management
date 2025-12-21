<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1Schema extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = GoogleCloudDatacatalogV1ColumnSchema::class;
  protected $columnsDataType = 'array';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
}


class_alias(GoogleCloudDatacatalogV1Schema::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1Schema');
