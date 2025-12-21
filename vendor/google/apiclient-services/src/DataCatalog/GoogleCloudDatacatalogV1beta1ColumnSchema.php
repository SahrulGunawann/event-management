<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ColumnSchema extends \Google\Collection
{
  protected $collection_key = 'subcolumns';
  public $column;
  public $description;
  public $mode;
  protected $subcolumnsType = GoogleCloudDatacatalogV1beta1ColumnSchema::class;
  protected $subcolumnsDataType = 'array';
  public $type;

  public function setColumn($column)
  {
    $this->column = $column;
  }
  public function getColumn()
  {
    return $this->column;
  }
  public function setDescription($description)
  {
    $this->description = $description;
  }
  public function getDescription()
  {
    return $this->description;
  }
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSubcolumns($subcolumns)
  {
    $this->subcolumns = $subcolumns;
  }
  
  public function getSubcolumns()
  {
    return $this->subcolumns;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1ColumnSchema::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ColumnSchema');
