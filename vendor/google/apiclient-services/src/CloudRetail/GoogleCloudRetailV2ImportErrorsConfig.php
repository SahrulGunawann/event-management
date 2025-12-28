<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ImportErrorsConfig extends \Google\Model
{
  
  public $gcsPrefix;

  
  public function setGcsPrefix($gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
}


class_alias(GoogleCloudRetailV2ImportErrorsConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ImportErrorsConfig');
