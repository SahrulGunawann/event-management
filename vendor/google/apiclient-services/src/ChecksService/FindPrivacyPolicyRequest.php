<?php


namespace Google\Service\ChecksService;

class FindPrivacyPolicyRequest extends \Google\Model
{
  
  public $websiteUri;

  
  public function setWebsiteUri($websiteUri)
  {
    $this->websiteUri = $websiteUri;
  }
  
  public function getWebsiteUri()
  {
    return $this->websiteUri;
  }
}


class_alias(FindPrivacyPolicyRequest::class, 'Google_Service_ChecksService_FindPrivacyPolicyRequest');
