<?php


namespace Google\Service\Container;

class PodCIDROverprovisionConfig extends \Google\Model
{
  
  public $disable;

  
  public function setDisable($disable)
  {
    $this->disable = $disable;
  }
  
  public function getDisable()
  {
    return $this->disable;
  }
}


class_alias(PodCIDROverprovisionConfig::class, 'Google_Service_Container_PodCIDROverprovisionConfig');
