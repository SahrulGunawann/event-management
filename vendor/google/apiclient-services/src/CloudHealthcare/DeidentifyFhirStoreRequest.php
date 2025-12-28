<?php


namespace Google\Service\CloudHealthcare;

class DeidentifyFhirStoreRequest extends \Google\Model
{
  protected $configType = DeidentifyConfig::class;
  protected $configDataType = '';
  
  public $destinationStore;
  
  public $gcsConfigUri;
  protected $resourceFilterType = FhirFilter::class;
  protected $resourceFilterDataType = '';
  
  public $skipModifiedResources;

  
  public function setConfig(DeidentifyConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setDestinationStore($destinationStore)
  {
    $this->destinationStore = $destinationStore;
  }
  
  public function getDestinationStore()
  {
    return $this->destinationStore;
  }
  
  public function setGcsConfigUri($gcsConfigUri)
  {
    $this->gcsConfigUri = $gcsConfigUri;
  }
  
  public function getGcsConfigUri()
  {
    return $this->gcsConfigUri;
  }
  
  public function setResourceFilter(FhirFilter $resourceFilter)
  {
    $this->resourceFilter = $resourceFilter;
  }
  
  public function getResourceFilter()
  {
    return $this->resourceFilter;
  }
  
  public function setSkipModifiedResources($skipModifiedResources)
  {
    $this->skipModifiedResources = $skipModifiedResources;
  }
  
  public function getSkipModifiedResources()
  {
    return $this->skipModifiedResources;
  }
}


class_alias(DeidentifyFhirStoreRequest::class, 'Google_Service_CloudHealthcare_DeidentifyFhirStoreRequest');
