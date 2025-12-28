<?php


namespace Google\Service\MigrationCenterAPI;

class AggregateAssetsValuesRequest extends \Google\Collection
{
  protected $collection_key = 'aggregations';
  protected $aggregationsType = Aggregation::class;
  protected $aggregationsDataType = 'array';
  
  public $filter;
  
  public $showHidden;

  
  public function setAggregations($aggregations)
  {
    $this->aggregations = $aggregations;
  }
  
  public function getAggregations()
  {
    return $this->aggregations;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setShowHidden($showHidden)
  {
    $this->showHidden = $showHidden;
  }
  
  public function getShowHidden()
  {
    return $this->showHidden;
  }
}


class_alias(AggregateAssetsValuesRequest::class, 'Google_Service_MigrationCenterAPI_AggregateAssetsValuesRequest');
