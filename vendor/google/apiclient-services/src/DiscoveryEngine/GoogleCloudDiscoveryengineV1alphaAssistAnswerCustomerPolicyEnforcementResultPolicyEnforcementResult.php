<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult extends \Google\Model
{
  protected $bannedPhraseEnforcementResultType = GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultBannedPhraseEnforcementResult::class;
  protected $bannedPhraseEnforcementResultDataType = '';
  protected $modelArmorEnforcementResultType = GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultModelArmorEnforcementResult::class;
  protected $modelArmorEnforcementResultDataType = '';

  
  public function setBannedPhraseEnforcementResult(GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultBannedPhraseEnforcementResult $bannedPhraseEnforcementResult)
  {
    $this->bannedPhraseEnforcementResult = $bannedPhraseEnforcementResult;
  }
  
  public function getBannedPhraseEnforcementResult()
  {
    return $this->bannedPhraseEnforcementResult;
  }
  
  public function setModelArmorEnforcementResult(GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultModelArmorEnforcementResult $modelArmorEnforcementResult)
  {
    $this->modelArmorEnforcementResult = $modelArmorEnforcementResult;
  }
  
  public function getModelArmorEnforcementResult()
  {
    return $this->modelArmorEnforcementResult;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult');
