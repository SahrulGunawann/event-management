<?php


namespace Google\Service\CloudSearch;

class DataSourceRestriction extends \Google\Collection
{
  protected $collection_key = 'filterOptions';
  protected $filterOptionsType = FilterOptions::class;
  protected $filterOptionsDataType = 'array';
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setFilterOptions($filterOptions)
  {
    $this->filterOptions = $filterOptions;
  }
  
  public function getFilterOptions()
  {
    return $this->filterOptions;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(DataSourceRestriction::class, 'Google_Service_CloudSearch_DataSourceRestriction');
