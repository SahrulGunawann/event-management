<?php


namespace Google\Service\Fitness;

class AggregateBy extends \Google\Model
{
  
  public $dataSourceId;
  
  public $dataTypeName;

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setDataTypeName($dataTypeName)
  {
    $this->dataTypeName = $dataTypeName;
  }
  
  public function getDataTypeName()
  {
    return $this->dataTypeName;
  }
}


class_alias(AggregateBy::class, 'Google_Service_Fitness_AggregateBy');
