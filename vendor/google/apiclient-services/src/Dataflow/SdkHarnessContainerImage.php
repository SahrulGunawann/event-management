<?php


namespace Google\Service\Dataflow;

class SdkHarnessContainerImage extends \Google\Collection
{
  protected $collection_key = 'capabilities';
  
  public $capabilities;
  
  public $containerImage;
  
  public $environmentId;
  
  public $useSingleCorePerContainer;

  
  public function setCapabilities($capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setContainerImage($containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setEnvironmentId($environmentId)
  {
    $this->environmentId = $environmentId;
  }
  
  public function getEnvironmentId()
  {
    return $this->environmentId;
  }
  
  public function setUseSingleCorePerContainer($useSingleCorePerContainer)
  {
    $this->useSingleCorePerContainer = $useSingleCorePerContainer;
  }
  
  public function getUseSingleCorePerContainer()
  {
    return $this->useSingleCorePerContainer;
  }
}


class_alias(SdkHarnessContainerImage::class, 'Google_Service_Dataflow_SdkHarnessContainerImage');
