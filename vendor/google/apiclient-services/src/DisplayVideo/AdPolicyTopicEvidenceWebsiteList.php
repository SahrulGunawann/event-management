<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceWebsiteList extends \Google\Collection
{
  protected $collection_key = 'websites';
  
  public $websites;

  
  public function setWebsites($websites)
  {
    $this->websites = $websites;
  }
  
  public function getWebsites()
  {
    return $this->websites;
  }
}


class_alias(AdPolicyTopicEvidenceWebsiteList::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceWebsiteList');
