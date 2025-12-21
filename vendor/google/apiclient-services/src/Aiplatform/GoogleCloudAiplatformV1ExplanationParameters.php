<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationParameters extends \Google\Collection
{
  protected $collection_key = 'outputIndices';
  protected $examplesType = GoogleCloudAiplatformV1Examples::class;
  protected $examplesDataType = '';
  protected $integratedGradientsAttributionType = GoogleCloudAiplatformV1IntegratedGradientsAttribution::class;
  protected $integratedGradientsAttributionDataType = '';
  
  public $outputIndices;
  protected $sampledShapleyAttributionType = GoogleCloudAiplatformV1SampledShapleyAttribution::class;
  protected $sampledShapleyAttributionDataType = '';
  
  public $topK;
  protected $xraiAttributionType = GoogleCloudAiplatformV1XraiAttribution::class;
  protected $xraiAttributionDataType = '';

  
  public function setExamples(GoogleCloudAiplatformV1Examples $examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setIntegratedGradientsAttribution(GoogleCloudAiplatformV1IntegratedGradientsAttribution $integratedGradientsAttribution)
  {
    $this->integratedGradientsAttribution = $integratedGradientsAttribution;
  }
  
  public function getIntegratedGradientsAttribution()
  {
    return $this->integratedGradientsAttribution;
  }
  
  public function setOutputIndices($outputIndices)
  {
    $this->outputIndices = $outputIndices;
  }
  
  public function getOutputIndices()
  {
    return $this->outputIndices;
  }
  
  public function setSampledShapleyAttribution(GoogleCloudAiplatformV1SampledShapleyAttribution $sampledShapleyAttribution)
  {
    $this->sampledShapleyAttribution = $sampledShapleyAttribution;
  }
  
  public function getSampledShapleyAttribution()
  {
    return $this->sampledShapleyAttribution;
  }
  
  public function setTopK($topK)
  {
    $this->topK = $topK;
  }
  
  public function getTopK()
  {
    return $this->topK;
  }
  
  public function setXraiAttribution(GoogleCloudAiplatformV1XraiAttribution $xraiAttribution)
  {
    $this->xraiAttribution = $xraiAttribution;
  }
  
  public function getXraiAttribution()
  {
    return $this->xraiAttribution;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationParameters::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationParameters');
