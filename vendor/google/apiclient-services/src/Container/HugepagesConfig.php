<?php


namespace Google\Service\Container;

class HugepagesConfig extends \Google\Model
{
  
  public $hugepageSize1g;
  
  public $hugepageSize2m;

  
  public function setHugepageSize1g($hugepageSize1g)
  {
    $this->hugepageSize1g = $hugepageSize1g;
  }
  
  public function getHugepageSize1g()
  {
    return $this->hugepageSize1g;
  }
  
  public function setHugepageSize2m($hugepageSize2m)
  {
    $this->hugepageSize2m = $hugepageSize2m;
  }
  
  public function getHugepageSize2m()
  {
    return $this->hugepageSize2m;
  }
}


class_alias(HugepagesConfig::class, 'Google_Service_Container_HugepagesConfig');
