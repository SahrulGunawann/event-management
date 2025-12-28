<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PairwiseMetricSpec extends \Google\Model
{
  
  public $baselineResponseFieldName;
  
  public $candidateResponseFieldName;
  protected $customOutputFormatConfigType = GoogleCloudAiplatformV1CustomOutputFormatConfig::class;
  protected $customOutputFormatConfigDataType = '';
  
  public $metricPromptTemplate;
  
  public $systemInstruction;

  
  public function setBaselineResponseFieldName($baselineResponseFieldName)
  {
    $this->baselineResponseFieldName = $baselineResponseFieldName;
  }
  
  public function getBaselineResponseFieldName()
  {
    return $this->baselineResponseFieldName;
  }
  
  public function setCandidateResponseFieldName($candidateResponseFieldName)
  {
    $this->candidateResponseFieldName = $candidateResponseFieldName;
  }
  
  public function getCandidateResponseFieldName()
  {
    return $this->candidateResponseFieldName;
  }
  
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


class_alias(GoogleCloudAiplatformV1PairwiseMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PairwiseMetricSpec');
