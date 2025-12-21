<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceDestinationMismatch extends \Google\Collection
{
  protected $collection_key = 'uriTypes';
  
  public $uriTypes;

  
  public function setUriTypes($uriTypes)
  {
    $this->uriTypes = $uriTypes;
  }
  
  public function getUriTypes()
  {
    return $this->uriTypes;
  }
}


class_alias(AdPolicyTopicEvidenceDestinationMismatch::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceDestinationMismatch');
