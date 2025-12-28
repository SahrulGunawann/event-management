<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantCustomerPolicyModelArmorConfig extends \Google\Model
{
  
  public const FAILURE_MODE_FAILURE_MODE_UNSPECIFIED = 'FAILURE_MODE_UNSPECIFIED';
  
  public const FAILURE_MODE_FAIL_OPEN = 'FAIL_OPEN';
  
  public const FAILURE_MODE_FAIL_CLOSED = 'FAIL_CLOSED';
  
  public $failureMode;
  
  public $responseTemplate;
  
  public $userPromptTemplate;

  
  public function setFailureMode($failureMode)
  {
    $this->failureMode = $failureMode;
  }
  
  public function getFailureMode()
  {
    return $this->failureMode;
  }
  
  public function setResponseTemplate($responseTemplate)
  {
    $this->responseTemplate = $responseTemplate;
  }
  
  public function getResponseTemplate()
  {
    return $this->responseTemplate;
  }
  
  public function setUserPromptTemplate($userPromptTemplate)
  {
    $this->userPromptTemplate = $userPromptTemplate;
  }
  
  public function getUserPromptTemplate()
  {
    return $this->userPromptTemplate;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantCustomerPolicyModelArmorConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantCustomerPolicyModelArmorConfig');
