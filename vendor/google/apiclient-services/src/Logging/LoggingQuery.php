<?php


namespace Google\Service\Logging;

class LoggingQuery extends \Google\Collection
{
  protected $collection_key = 'summaryFields';
  
  public $filter;
  
  public $summaryFieldEnd;
  
  public $summaryFieldStart;
  protected $summaryFieldsType = SummaryField::class;
  protected $summaryFieldsDataType = 'array';

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setSummaryFieldEnd($summaryFieldEnd)
  {
    $this->summaryFieldEnd = $summaryFieldEnd;
  }
  
  public function getSummaryFieldEnd()
  {
    return $this->summaryFieldEnd;
  }
  
  public function setSummaryFieldStart($summaryFieldStart)
  {
    $this->summaryFieldStart = $summaryFieldStart;
  }
  
  public function getSummaryFieldStart()
  {
    return $this->summaryFieldStart;
  }
  
  public function setSummaryFields($summaryFields)
  {
    $this->summaryFields = $summaryFields;
  }
  
  public function getSummaryFields()
  {
    return $this->summaryFields;
  }
}


class_alias(LoggingQuery::class, 'Google_Service_Logging_LoggingQuery');
