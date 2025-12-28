<?php


namespace Google\Service\ServiceControl;

class V2LogEntryOperation extends \Google\Model
{
  
  public $first;
  
  public $id;
  
  public $last;
  
  public $producer;

  
  public function setFirst($first)
  {
    $this->first = $first;
  }
  
  public function getFirst()
  {
    return $this->first;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLast($last)
  {
    $this->last = $last;
  }
  
  public function getLast()
  {
    return $this->last;
  }
  
  public function setProducer($producer)
  {
    $this->producer = $producer;
  }
  
  public function getProducer()
  {
    return $this->producer;
  }
}


class_alias(V2LogEntryOperation::class, 'Google_Service_ServiceControl_V2LogEntryOperation');
