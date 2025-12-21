<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SequentialSegment extends \Google\Model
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


class_alias(GoogleCloudDatalabelingV1beta1SequentialSegment::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SequentialSegment');
