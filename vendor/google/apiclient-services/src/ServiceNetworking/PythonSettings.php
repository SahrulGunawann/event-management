<?php


namespace Google\Service\ServiceNetworking;

class PythonSettings extends \Google\Model
{
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';
  protected $experimentalFeaturesType = ExperimentalFeatures::class;
  protected $experimentalFeaturesDataType = '';

  
  public function setCommon(CommonLanguageSettings $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setExperimentalFeatures(ExperimentalFeatures $experimentalFeatures)
  {
    $this->experimentalFeatures = $experimentalFeatures;
  }
  
  public function getExperimentalFeatures()
  {
    return $this->experimentalFeatures;
  }
}


class_alias(PythonSettings::class, 'Google_Service_ServiceNetworking_PythonSettings');
