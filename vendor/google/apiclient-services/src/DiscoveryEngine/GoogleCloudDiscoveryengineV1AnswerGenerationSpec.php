<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerGenerationSpec extends \Google\Model
{
  protected $userDefinedClassifierSpecType = GoogleCloudDiscoveryengineV1AnswerGenerationSpecUserDefinedClassifierSpec::class;
  protected $userDefinedClassifierSpecDataType = '';

  
  public function setUserDefinedClassifierSpec(GoogleCloudDiscoveryengineV1AnswerGenerationSpecUserDefinedClassifierSpec $userDefinedClassifierSpec)
  {
    $this->userDefinedClassifierSpec = $userDefinedClassifierSpec;
  }
  
  public function getUserDefinedClassifierSpec()
  {
    return $this->userDefinedClassifierSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerGenerationSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerGenerationSpec');
