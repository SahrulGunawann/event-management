<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ZoneDiscoverySpecJsonOptions extends \Google\Model
{
  
  public $disableTypeInference;
  
  public $encoding;

  
  public function setDisableTypeInference($disableTypeInference)
  {
    $this->disableTypeInference = $disableTypeInference;
  }
  
  public function getDisableTypeInference()
  {
    return $this->disableTypeInference;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(GoogleCloudDataplexV1ZoneDiscoverySpecJsonOptions::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ZoneDiscoverySpecJsonOptions');
