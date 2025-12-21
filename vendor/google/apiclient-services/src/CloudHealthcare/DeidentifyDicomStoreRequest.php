<?php


namespace Google\Service\CloudHealthcare;

class DeidentifyDicomStoreRequest extends \Google\Model
{
  protected $configType = DeidentifyConfig::class;
  protected $configDataType = '';
  
  public $destinationStore;
  protected $filterConfigType = DicomFilterConfig::class;
  protected $filterConfigDataType = '';
  
  public $gcsConfigUri;

  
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
  
  public function setFilterConfig(DicomFilterConfig $filterConfig)
  {
    $this->filterConfig = $filterConfig;
  }
  
  public function getFilterConfig()
  {
    return $this->filterConfig;
  }
  
  public function setGcsConfigUri($gcsConfigUri)
  {
    $this->gcsConfigUri = $gcsConfigUri;
  }
  
  public function getGcsConfigUri()
  {
    return $this->gcsConfigUri;
  }
}


class_alias(DeidentifyDicomStoreRequest::class, 'Google_Service_CloudHealthcare_DeidentifyDicomStoreRequest');
