<?php


namespace Google\Service\ChecksService;

class FindPrivacyPolicyResponse extends \Google\Model
{
  
  public $privacyPolicy;

  
  public function setPrivacyPolicy($privacyPolicy)
  {
    $this->privacyPolicy = $privacyPolicy;
  }
  
  public function getPrivacyPolicy()
  {
    return $this->privacyPolicy;
  }
}


class_alias(FindPrivacyPolicyResponse::class, 'Google_Service_ChecksService_FindPrivacyPolicyResponse');
