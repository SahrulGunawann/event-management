<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ImportUserEventsRequest extends \Google\Model
{
  protected $errorsConfigType = GoogleCloudRetailV2ImportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $inputConfigType = GoogleCloudRetailV2UserEventInputConfig::class;
  protected $inputConfigDataType = '';

  
  public function setErrorsConfig(GoogleCloudRetailV2ImportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setInputConfig(GoogleCloudRetailV2UserEventInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
}


class_alias(GoogleCloudRetailV2ImportUserEventsRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ImportUserEventsRequest');
