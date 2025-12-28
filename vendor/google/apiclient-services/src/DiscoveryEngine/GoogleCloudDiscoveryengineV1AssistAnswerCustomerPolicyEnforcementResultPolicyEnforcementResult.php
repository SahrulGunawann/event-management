<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult extends \Google\Model
{
  protected $bannedPhraseEnforcementResultType = GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultBannedPhraseEnforcementResult::class;
  protected $bannedPhraseEnforcementResultDataType = '';
  protected $modelArmorEnforcementResultType = GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultModelArmorEnforcementResult::class;
  protected $modelArmorEnforcementResultDataType = '';

  
  public function setBannedPhraseEnforcementResult(GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultBannedPhraseEnforcementResult $bannedPhraseEnforcementResult)
  {
    $this->bannedPhraseEnforcementResult = $bannedPhraseEnforcementResult;
  }
  
  public function getBannedPhraseEnforcementResult()
  {
    return $this->bannedPhraseEnforcementResult;
  }
  
  public function setModelArmorEnforcementResult(GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultModelArmorEnforcementResult $modelArmorEnforcementResult)
  {
    $this->modelArmorEnforcementResult = $modelArmorEnforcementResult;
  }
  
  public function getModelArmorEnforcementResult()
  {
    return $this->modelArmorEnforcementResult;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult');
