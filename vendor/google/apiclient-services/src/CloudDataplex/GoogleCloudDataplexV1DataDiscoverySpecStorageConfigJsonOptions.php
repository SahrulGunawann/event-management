<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoverySpecStorageConfigJsonOptions extends \Google\Model
{
  
  public $encoding;
  
  public $typeInferenceDisabled;

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setTypeInferenceDisabled($typeInferenceDisabled)
  {
    $this->typeInferenceDisabled = $typeInferenceDisabled;
  }
  
  public function getTypeInferenceDisabled()
  {
    return $this->typeInferenceDisabled;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoverySpecStorageConfigJsonOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoverySpecStorageConfigJsonOptions');
