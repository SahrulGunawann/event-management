<?php


namespace Google\Service\Genomics;

class TimestampedEvent extends \Google\Model
{
  
  public $data;
  
  public $timestamp;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(TimestampedEvent::class, 'Google_Service_Genomics_TimestampedEvent');
