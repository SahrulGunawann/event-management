<?php


namespace Google\Service\ServiceNetworking;

class VpcServiceControls extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(VpcServiceControls::class, 'Google_Service_ServiceNetworking_VpcServiceControls');
