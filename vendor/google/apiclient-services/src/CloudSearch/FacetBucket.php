<?php


namespace Google\Service\CloudSearch;

class FacetBucket extends \Google\Model
{
  
  public $count;
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  
  public $percentage;
  protected $valueType = Value::class;
  protected $valueDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setValue(Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(FacetBucket::class, 'Google_Service_CloudSearch_FacetBucket');
