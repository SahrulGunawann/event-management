<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ActionFailedSecurityPolicyApply extends \Google\Model
{
  
  public $asset;

  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
}


class_alias(GoogleCloudDataplexV1ActionFailedSecurityPolicyApply::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ActionFailedSecurityPolicyApply');
