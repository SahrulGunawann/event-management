<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineJobRuntimeConfig extends \Google\Model
{
  
  public const FAILURE_POLICY_PIPELINE_FAILURE_POLICY_UNSPECIFIED = 'PIPELINE_FAILURE_POLICY_UNSPECIFIED';
  
  public const FAILURE_POLICY_PIPELINE_FAILURE_POLICY_FAIL_SLOW = 'PIPELINE_FAILURE_POLICY_FAIL_SLOW';
  
  public const FAILURE_POLICY_PIPELINE_FAILURE_POLICY_FAIL_FAST = 'PIPELINE_FAILURE_POLICY_FAIL_FAST';
  
  public $failurePolicy;
  
  public $gcsOutputDirectory;
  protected $inputArtifactsType = GoogleCloudAiplatformV1PipelineJobRuntimeConfigInputArtifact::class;
  protected $inputArtifactsDataType = 'map';
  
  public $parameterValues;
  protected $parametersType = GoogleCloudAiplatformV1Value::class;
  protected $parametersDataType = 'map';

  
  public function setFailurePolicy($failurePolicy)
  {
    $this->failurePolicy = $failurePolicy;
  }
  
  public function getFailurePolicy()
  {
    return $this->failurePolicy;
  }
  
  public function setGcsOutputDirectory($gcsOutputDirectory)
  {
    $this->gcsOutputDirectory = $gcsOutputDirectory;
  }
  
  public function getGcsOutputDirectory()
  {
    return $this->gcsOutputDirectory;
  }
  
  public function setInputArtifacts($inputArtifacts)
  {
    $this->inputArtifacts = $inputArtifacts;
  }
  
  public function getInputArtifacts()
  {
    return $this->inputArtifacts;
  }
  
  public function setParameterValues($parameterValues)
  {
    $this->parameterValues = $parameterValues;
  }
  
  public function getParameterValues()
  {
    return $this->parameterValues;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineJobRuntimeConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineJobRuntimeConfig');
