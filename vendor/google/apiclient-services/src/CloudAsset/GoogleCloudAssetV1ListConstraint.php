<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1ListConstraint extends \Google\Model
{
  
  public $supportsIn;
  
  public $supportsUnder;

  
  public function setSupportsIn($supportsIn)
  {
    $this->supportsIn = $supportsIn;
  }
  
  public function getSupportsIn()
  {
    return $this->supportsIn;
  }
  
  public function setSupportsUnder($supportsUnder)
  {
    $this->supportsUnder = $supportsUnder;
  }
  
  public function getSupportsUnder()
  {
    return $this->supportsUnder;
  }
}


class_alias(GoogleCloudAssetV1ListConstraint::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1ListConstraint');
