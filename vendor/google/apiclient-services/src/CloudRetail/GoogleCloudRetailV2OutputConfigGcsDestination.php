<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2OutputConfigGcsDestination extends \Google\Model
{
  
  public $outputUriPrefix;

  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
  }
}


class_alias(GoogleCloudRetailV2OutputConfigGcsDestination::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2OutputConfigGcsDestination');
