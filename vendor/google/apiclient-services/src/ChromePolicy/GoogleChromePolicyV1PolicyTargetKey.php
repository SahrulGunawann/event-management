<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1PolicyTargetKey extends \Google\Model
{
  
  public $additionalTargetKeys;
  
  public $targetResource;

  
  public function setAdditionalTargetKeys($additionalTargetKeys)
  {
    $this->additionalTargetKeys = $additionalTargetKeys;
  }
  
  public function getAdditionalTargetKeys()
  {
    return $this->additionalTargetKeys;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
}


class_alias(GoogleChromePolicyV1PolicyTargetKey::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1PolicyTargetKey');
