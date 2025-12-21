<?php


namespace Google\Service\CCAIPlatform;

class EmployeeInfo extends \Google\Collection
{
  protected $collection_key = 'unwantedEventIntervals';
  
  public $id;
  protected $unwantedEventIntervalsType = UnwantedEventInterval::class;
  protected $unwantedEventIntervalsDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setUnwantedEventIntervals($unwantedEventIntervals)
  {
    $this->unwantedEventIntervals = $unwantedEventIntervals;
  }
  
  public function getUnwantedEventIntervals()
  {
    return $this->unwantedEventIntervals;
  }
}


class_alias(EmployeeInfo::class, 'Google_Service_CCAIPlatform_EmployeeInfo');
