<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaServingConfigDataStore extends \Google\Model
{
  
  public $disabledForServing;

  
  public function setDisabledForServing($disabledForServing)
  {
    $this->disabledForServing = $disabledForServing;
  }
  
  public function getDisabledForServing()
  {
    return $this->disabledForServing;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaServingConfigDataStore::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaServingConfigDataStore');
