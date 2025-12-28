<?php


namespace Google\Service\Firestore;

class Filter extends \Google\Model
{
  protected $compositeFilterType = CompositeFilter::class;
  protected $compositeFilterDataType = '';
  protected $fieldFilterType = FieldFilter::class;
  protected $fieldFilterDataType = '';
  protected $unaryFilterType = UnaryFilter::class;
  protected $unaryFilterDataType = '';

  
  public function setCompositeFilter(CompositeFilter $compositeFilter)
  {
    $this->compositeFilter = $compositeFilter;
  }
  
  public function getCompositeFilter()
  {
    return $this->compositeFilter;
  }
  
  public function setFieldFilter(FieldFilter $fieldFilter)
  {
    $this->fieldFilter = $fieldFilter;
  }
  
  public function getFieldFilter()
  {
    return $this->fieldFilter;
  }
  
  public function setUnaryFilter(UnaryFilter $unaryFilter)
  {
    $this->unaryFilter = $unaryFilter;
  }
  
  public function getUnaryFilter()
  {
    return $this->unaryFilter;
  }
}


class_alias(Filter::class, 'Google_Service_Firestore_Filter');
