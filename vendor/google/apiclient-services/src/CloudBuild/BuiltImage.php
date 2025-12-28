<?php


namespace Google\Service\CloudBuild;

class BuiltImage extends \Google\Model
{
  
  public $digest;
  
  public $name;
  protected $pushTimingType = TimeSpan::class;
  protected $pushTimingDataType = '';

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPushTiming(TimeSpan $pushTiming)
  {
    $this->pushTiming = $pushTiming;
  }
  
  public function getPushTiming()
  {
    return $this->pushTiming;
  }
}


class_alias(BuiltImage::class, 'Google_Service_CloudBuild_BuiltImage');
