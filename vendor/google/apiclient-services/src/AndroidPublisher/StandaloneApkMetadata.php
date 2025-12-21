<?php


namespace Google\Service\AndroidPublisher;

class StandaloneApkMetadata extends \Google\Collection
{
  protected $collection_key = 'fusedModuleName';
  
  public $fusedModuleName;

  
  public function setFusedModuleName($fusedModuleName)
  {
    $this->fusedModuleName = $fusedModuleName;
  }
  
  public function getFusedModuleName()
  {
    return $this->fusedModuleName;
  }
}


class_alias(StandaloneApkMetadata::class, 'Google_Service_AndroidPublisher_StandaloneApkMetadata');
