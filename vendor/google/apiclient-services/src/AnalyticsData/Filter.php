<?php


namespace Google\Service\AnalyticsData;

class Filter extends \Google\Model
{
  protected $betweenFilterType = BetweenFilter::class;
  protected $betweenFilterDataType = '';
  protected $emptyFilterType = EmptyFilter::class;
  protected $emptyFilterDataType = '';
  
  public $fieldName;
  protected $inListFilterType = InListFilter::class;
  protected $inListFilterDataType = '';
  protected $numericFilterType = NumericFilter::class;
  protected $numericFilterDataType = '';
  protected $stringFilterType = StringFilter::class;
  protected $stringFilterDataType = '';

  
  public function setBetweenFilter(BetweenFilter $betweenFilter)
  {
    $this->betweenFilter = $betweenFilter;
  }
  
  public function getBetweenFilter()
  {
    return $this->betweenFilter;
  }
  
  public function setEmptyFilter(EmptyFilter $emptyFilter)
  {
    $this->emptyFilter = $emptyFilter;
  }
  
  public function getEmptyFilter()
  {
    return $this->emptyFilter;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setInListFilter(InListFilter $inListFilter)
  {
    $this->inListFilter = $inListFilter;
  }
  
  public function getInListFilter()
  {
    return $this->inListFilter;
  }
  
  public function setNumericFilter(NumericFilter $numericFilter)
  {
    $this->numericFilter = $numericFilter;
  }
  
  public function getNumericFilter()
  {
    return $this->numericFilter;
  }
  
  public function setStringFilter(StringFilter $stringFilter)
  {
    $this->stringFilter = $stringFilter;
  }
  
  public function getStringFilter()
  {
    return $this->stringFilter;
  }
}


class_alias(Filter::class, 'Google_Service_AnalyticsData_Filter');
