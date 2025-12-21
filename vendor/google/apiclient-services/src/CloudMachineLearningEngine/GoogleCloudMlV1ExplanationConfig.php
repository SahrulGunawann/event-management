<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ExplanationConfig extends \Google\Model
{
  protected $integratedGradientsAttributionType = GoogleCloudMlV1IntegratedGradientsAttribution::class;
  protected $integratedGradientsAttributionDataType = '';
  protected $sampledShapleyAttributionType = GoogleCloudMlV1SampledShapleyAttribution::class;
  protected $sampledShapleyAttributionDataType = '';
  protected $xraiAttributionType = GoogleCloudMlV1XraiAttribution::class;
  protected $xraiAttributionDataType = '';

  
  public function setIntegratedGradientsAttribution(GoogleCloudMlV1IntegratedGradientsAttribution $integratedGradientsAttribution)
  {
    $this->integratedGradientsAttribution = $integratedGradientsAttribution;
  }
  
  public function getIntegratedGradientsAttribution()
  {
    return $this->integratedGradientsAttribution;
  }
  
  public function setSampledShapleyAttribution(GoogleCloudMlV1SampledShapleyAttribution $sampledShapleyAttribution)
  {
    $this->sampledShapleyAttribution = $sampledShapleyAttribution;
  }
  
  public function getSampledShapleyAttribution()
  {
    return $this->sampledShapleyAttribution;
  }
  
  public function setXraiAttribution(GoogleCloudMlV1XraiAttribution $xraiAttribution)
  {
    $this->xraiAttribution = $xraiAttribution;
  }
  
  public function getXraiAttribution()
  {
    return $this->xraiAttribution;
  }
}


class_alias(GoogleCloudMlV1ExplanationConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ExplanationConfig');
