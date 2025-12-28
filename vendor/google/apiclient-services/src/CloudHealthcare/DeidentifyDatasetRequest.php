<?php


namespace Google\Service\CloudHealthcare;

class DeidentifyDatasetRequest extends \Google\Model
{
  protected $configType = DeidentifyConfig::class;
  protected $configDataType = '';
  
  public $destinationDataset;
  
  public $gcsConfigUri;

  
  public function setConfig(DeidentifyConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setDestinationDataset($destinationDataset)
  {
    $this->destinationDataset = $destinationDataset;
  }
  
  public function getDestinationDataset()
  {
    return $this->destinationDataset;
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


class_alias(DeidentifyDatasetRequest::class, 'Google_Service_CloudHealthcare_DeidentifyDatasetRequest');
