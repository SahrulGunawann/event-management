<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DateRange extends \Google\Model
{
  
  public $end;
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(GoogleCloudApigeeV1DateRange::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DateRange');
