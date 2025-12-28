<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PointwiseMetricSpec extends \Google\Model
{
  protected $customOutputFormatConfigType = GoogleCloudAiplatformV1CustomOutputFormatConfig::class;
  protected $customOutputFormatConfigDataType = '';
  
  public $metricPromptTemplate;
  
  public $systemInstruction;

  
  public function setCustomOutputFormatConfig(GoogleCloudAiplatformV1CustomOutputFormatConfig $customOutputFormatConfig)
  {
    $this->customOutputFormatConfig = $customOutputFormatConfig;
  }
  
  public function getCustomOutputFormatConfig()
  {
    return $this->customOutputFormatConfig;
  }
  
  public function setMetricPromptTemplate($metricPromptTemplate)
  {
    $this->metricPromptTemplate = $metricPromptTemplate;
  }
  
  public function getMetricPromptTemplate()
  {
    return $this->metricPromptTemplate;
  }
  
  public function setSystemInstruction($systemInstruction)
  {
    $this->systemInstruction = $systemInstruction;
  }
  
  public function getSystemInstruction()
  {
    return $this->systemInstruction;
  }
}


class_alias(GoogleCloudAiplatformV1PointwiseMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PointwiseMetricSpec');
