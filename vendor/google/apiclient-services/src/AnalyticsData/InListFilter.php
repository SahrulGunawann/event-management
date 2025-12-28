<?php


namespace Google\Service\AnalyticsData;

class InListFilter extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $caseSensitive;
  
  public $values;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(InListFilter::class, 'Google_Service_AnalyticsData_InListFilter');
