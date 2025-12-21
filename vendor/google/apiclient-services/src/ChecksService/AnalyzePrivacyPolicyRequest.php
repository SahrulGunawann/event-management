<?php


namespace Google\Service\ChecksService;

class AnalyzePrivacyPolicyRequest extends \Google\Model
{
  
  public $privacyPolicyPageContent;
  
  public $privacyPolicyUri;

  
  public function setPrivacyPolicyPageContent($privacyPolicyPageContent)
  {
    $this->privacyPolicyPageContent = $privacyPolicyPageContent;
  }
  
  public function getPrivacyPolicyPageContent()
  {
    return $this->privacyPolicyPageContent;
  }
  
  public function setPrivacyPolicyUri($privacyPolicyUri)
  {
    $this->privacyPolicyUri = $privacyPolicyUri;
  }
  
  public function getPrivacyPolicyUri()
  {
    return $this->privacyPolicyUri;
  }
}


class_alias(AnalyzePrivacyPolicyRequest::class, 'Google_Service_ChecksService_AnalyzePrivacyPolicyRequest');
