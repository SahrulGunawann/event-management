<?php


namespace Google\Service\Monitoring;

class Explicit extends \Google\Collection
{
  protected $collection_key = 'bounds';
  
  public $bounds;

  public function setBounds($bounds)
  {
    $this->bounds = $bounds;
  }
  public function getBounds()
  {
    return $this->bounds;
  }
}


class_alias(Explicit::class, 'Google_Service_Monitoring_Explicit');
