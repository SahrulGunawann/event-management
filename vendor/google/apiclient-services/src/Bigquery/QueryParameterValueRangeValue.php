<?php


namespace Google\Service\Bigquery;

class QueryParameterValueRangeValue extends \Google\Model
{
  protected $endType = QueryParameterValue::class;
  protected $endDataType = '';
  protected $startType = QueryParameterValue::class;
  protected $startDataType = '';

  
  public function setEnd(QueryParameterValue $end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart(QueryParameterValue $start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(QueryParameterValueRangeValue::class, 'Google_Service_Bigquery_QueryParameterValueRangeValue');
