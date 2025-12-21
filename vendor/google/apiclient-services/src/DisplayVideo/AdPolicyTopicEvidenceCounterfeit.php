<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceCounterfeit extends \Google\Collection
{
  protected $collection_key = 'owners';
  
  public $owners;

  
  public function setOwners($owners)
  {
    $this->owners = $owners;
  }
  
  public function getOwners()
  {
    return $this->owners;
  }
}


class_alias(AdPolicyTopicEvidenceCounterfeit::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceCounterfeit');
