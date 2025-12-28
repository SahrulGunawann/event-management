<?php


namespace Google\Service\Reports;

class ActivityEventsParametersMessageValue extends \Google\Collection
{
  protected $collection_key = 'parameter';
  protected $parameterType = NestedParameter::class;
  protected $parameterDataType = 'array';

  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
}


class_alias(ActivityEventsParametersMessageValue::class, 'Google_Service_Reports_ActivityEventsParametersMessageValue');
