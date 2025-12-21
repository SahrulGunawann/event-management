<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ServingConfigDataStore extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1ServingConfigDataStore::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ServingConfigDataStore');
