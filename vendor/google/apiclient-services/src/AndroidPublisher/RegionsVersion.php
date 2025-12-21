<?php


namespace Google\Service\AndroidPublisher;

class RegionsVersion extends \Google\Model
{
  
  public $version;

  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(RegionsVersion::class, 'Google_Service_AndroidPublisher_RegionsVersion');
