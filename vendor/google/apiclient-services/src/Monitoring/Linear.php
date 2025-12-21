<?php


namespace Google\Service\Monitoring;

class Linear extends \Google\Model
{
  
  public $numFiniteBuckets;
  
  public $offset;
  
  public $width;

  
  public function setNumFiniteBuckets($numFiniteBuckets)
  {
    $this->numFiniteBuckets = $numFiniteBuckets;
  }
  
  public function getNumFiniteBuckets()
  {
    return $this->numFiniteBuckets;
  }
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  public function getOffset()
  {
    return $this->offset;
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


class_alias(Linear::class, 'Google_Service_Monitoring_Linear');
