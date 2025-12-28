<?php


namespace Google\Service\AndroidPublisher;

class SdkVersion extends \Google\Model
{
  
  public $min;

  
  public function setMin($min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(SdkVersion::class, 'Google_Service_AndroidPublisher_SdkVersion');
