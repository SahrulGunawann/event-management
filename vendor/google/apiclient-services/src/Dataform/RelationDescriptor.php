<?php


namespace Google\Service\Dataform;

class RelationDescriptor extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $bigqueryLabels;
  protected $columnsType = ColumnDescriptor::class;
  protected $columnsDataType = 'array';
  
  public $description;

  
  public function setBigqueryLabels($bigqueryLabels)
  {
    $this->bigqueryLabels = $bigqueryLabels;
  }
  
  public function getBigqueryLabels()
  {
    return $this->bigqueryLabels;
  }
  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(RelationDescriptor::class, 'Google_Service_Dataform_RelationDescriptor');
