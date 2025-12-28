<?php


namespace Google\Service\GKEHub;

class DataplaneV2FeatureSpec extends \Google\Model
{
  
  public $enableEncryption;

  
  public function setEnableEncryption($enableEncryption)
  {
    $this->enableEncryption = $enableEncryption;
  }
  
  public function getEnableEncryption()
  {
    return $this->enableEncryption;
  }
}


class_alias(DataplaneV2FeatureSpec::class, 'Google_Service_GKEHub_DataplaneV2FeatureSpec');
