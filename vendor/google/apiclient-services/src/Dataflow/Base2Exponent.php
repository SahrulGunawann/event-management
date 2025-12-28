<?php


namespace Google\Service\Dataflow;

class Base2Exponent extends \Google\Model
{
  
  public $numberOfBuckets;
  
  public $scale;

  
  public function setNumberOfBuckets($numberOfBuckets)
  {
    $this->numberOfBuckets = $numberOfBuckets;
  }
  
  public function getNumberOfBuckets()
  {
    return $this->numberOfBuckets;
  }
  
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  
  public function getScale()
  {
    return $this->scale;
  }
}


class_alias(Base2Exponent::class, 'Google_Service_Dataflow_Base2Exponent');
