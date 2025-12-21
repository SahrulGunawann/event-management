<?php


namespace Google\Service\Container;

class K8sBetaAPIConfig extends \Google\Collection
{
  protected $collection_key = 'enabledApis';
  
  public $enabledApis;

  
  public function setEnabledApis($enabledApis)
  {
    $this->enabledApis = $enabledApis;
  }
  
  public function getEnabledApis()
  {
    return $this->enabledApis;
  }
}


class_alias(K8sBetaAPIConfig::class, 'Google_Service_Container_K8sBetaAPIConfig');
