<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductAttributeInterval extends \Google\Model
{
  protected $intervalType = GoogleCloudRetailV2Interval::class;
  protected $intervalDataType = '';
  
  public $name;

  
  public function setInterval(GoogleCloudRetailV2Interval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRetailV2ProductAttributeInterval::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductAttributeInterval');
