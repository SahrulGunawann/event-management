<?php


namespace Google\Service\CloudRedis;

class GCBDRConfiguration extends \Google\Model
{
  
  public $gcbdrManaged;

  
  public function setGcbdrManaged($gcbdrManaged)
  {
    $this->gcbdrManaged = $gcbdrManaged;
  }
  
  public function getGcbdrManaged()
  {
    return $this->gcbdrManaged;
  }
}


class_alias(GCBDRConfiguration::class, 'Google_Service_CloudRedis_GCBDRConfiguration');
