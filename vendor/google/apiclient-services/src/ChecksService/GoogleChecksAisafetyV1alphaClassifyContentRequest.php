<?php


namespace Google\Service\ChecksService;

class GoogleChecksAisafetyV1alphaClassifyContentRequest extends \Google\Collection
{
  
  public const CLASSIFIER_VERSION_CLASSIFIER_VERSION_UNSPECIFIED = 'CLASSIFIER_VERSION_UNSPECIFIED';
  
  public const CLASSIFIER_VERSION_STABLE = 'STABLE';
  
  public const CLASSIFIER_VERSION_LATEST = 'LATEST';
  protected $collection_key = 'policies';
  
  public $classifierVersion;
  protected $contextType = GoogleChecksAisafetyV1alphaClassifyContentRequestContext::class;
  protected $contextDataType = '';
  protected $inputType = GoogleChecksAisafetyV1alphaClassifyContentRequestInputContent::class;
  protected $inputDataType = '';
  protected $policiesType = GoogleChecksAisafetyV1alphaClassifyContentRequestPolicyConfig::class;
  protected $policiesDataType = 'array';

  
  public function setClassifierVersion($classifierVersion)
  {
    $this->classifierVersion = $classifierVersion;
  }
  
  public function getClassifierVersion()
  {
    return $this->classifierVersion;
  }
  
  public function setContext(GoogleChecksAisafetyV1alphaClassifyContentRequestContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setInput(GoogleChecksAisafetyV1alphaClassifyContentRequestInputContent $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(GoogleChecksAisafetyV1alphaClassifyContentRequest::class, 'Google_Service_ChecksService_GoogleChecksAisafetyV1alphaClassifyContentRequest');
