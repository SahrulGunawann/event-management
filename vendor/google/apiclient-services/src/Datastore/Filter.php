<?php


namespace Google\Service\Datastore;

class Filter extends \Google\Model
{
  protected $compositeFilterType = CompositeFilter::class;
  protected $compositeFilterDataType = '';
  protected $propertyFilterType = PropertyFilter::class;
  protected $propertyFilterDataType = '';

  
  public function setCompositeFilter(CompositeFilter $compositeFilter)
  {
    $this->compositeFilter = $compositeFilter;
  }
  
  public function getCompositeFilter()
  {
    return $this->compositeFilter;
  }
  
  public function setPropertyFilter(PropertyFilter $propertyFilter)
  {
    $this->propertyFilter = $propertyFilter;
  }
  
  public function getPropertyFilter()
  {
    return $this->propertyFilter;
  }
}


class_alias(Filter::class, 'Google_Service_Datastore_Filter');
