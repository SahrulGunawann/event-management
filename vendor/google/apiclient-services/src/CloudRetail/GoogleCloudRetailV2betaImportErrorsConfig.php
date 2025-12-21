<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaImportErrorsConfig extends \Google\Model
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


class_alias(GoogleCloudRetailV2betaImportErrorsConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaImportErrorsConfig');
