<?php


namespace Google\Service\CloudSearch;

class Filter extends \Google\Model
{
  protected $compositeFilterType = CompositeFilter::class;
  protected $compositeFilterDataType = '';
  protected $valueFilterType = ValueFilter::class;
  protected $valueFilterDataType = '';

  
  public function setCompositeFilter(CompositeFilter $compositeFilter)
  {
    $this->compositeFilter = $compositeFilter;
  }
  
  public function getCompositeFilter()
  {
    return $this->compositeFilter;
  }
  
  public function setValueFilter(ValueFilter $valueFilter)
  {
    $this->valueFilter = $valueFilter;
  }
  
  public function getValueFilter()
  {
    return $this->valueFilter;
  }
}


class_alias(Filter::class, 'Google_Service_CloudSearch_Filter');
