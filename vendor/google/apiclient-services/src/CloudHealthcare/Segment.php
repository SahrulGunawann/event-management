<?php


namespace Google\Service\CloudHealthcare;

class Segment extends \Google\Model
{
  
  public $fields;
  
  public $segmentId;
  
  public $setId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setSegmentId($segmentId)
  {
    $this->segmentId = $segmentId;
  }
  
  public function getSegmentId()
  {
    return $this->segmentId;
  }
  
  public function setSetId($setId)
  {
    $this->setId = $setId;
  }
  
  public function getSetId()
  {
    return $this->setId;
  }
}


class_alias(Segment::class, 'Google_Service_CloudHealthcare_Segment');
