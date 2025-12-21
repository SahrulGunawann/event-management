<?php


namespace Google\Service\Bigquery;

class CategoricalValue extends \Google\Collection
{
  protected $collection_key = 'categoryCounts';
  protected $categoryCountsType = CategoryCount::class;
  protected $categoryCountsDataType = 'array';

  
  public function setCategoryCounts($categoryCounts)
  {
    $this->categoryCounts = $categoryCounts;
  }
  
  public function getCategoryCounts()
  {
    return $this->categoryCounts;
  }
}


class_alias(CategoricalValue::class, 'Google_Service_Bigquery_CategoricalValue');
