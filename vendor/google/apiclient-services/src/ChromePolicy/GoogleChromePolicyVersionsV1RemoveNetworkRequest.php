<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1RemoveNetworkRequest extends \Google\Model
{
  
  public $networkId;
  
  public $targetResource;

  
  public function setNetworkId($networkId)
  {
    $this->networkId = $networkId;
  }
  
  public function getNetworkId()
  {
    return $this->networkId;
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


class_alias(GoogleChromePolicyVersionsV1RemoveNetworkRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1RemoveNetworkRequest');
