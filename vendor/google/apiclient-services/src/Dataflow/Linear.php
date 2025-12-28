<?php


namespace Google\Service\Dataflow;

class Linear extends \Google\Model
{
  
  public $numberOfBuckets;
  
  public $start;
  
  public $width;

  
  public function setNumberOfBuckets($numberOfBuckets)
  {
    $this->numberOfBuckets = $numberOfBuckets;
  }
  
  public function getNumberOfBuckets()
  {
    return $this->numberOfBuckets;
  }
  public function setStart($start)
  {
    $this->start = $start;
  }
  public function getStart()
  {
    return $this->start;
  }
  public function setWidth($width)
  {
    $this->width = $width;
  }
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(Linear::class, 'Google_Service_Dataflow_Linear');
