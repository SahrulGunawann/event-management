<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfigNotebooklmConfigModelArmorConfig extends \Google\Model
{
  
  public $responseTemplate;
  
  public $userPromptTemplate;

  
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


class_alias(GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfigNotebooklmConfigModelArmorConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfigNotebooklmConfigModelArmorConfig');
