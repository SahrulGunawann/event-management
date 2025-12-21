<?php


namespace Google\Service\CloudHealthcare;

class DicomFilterConfig extends \Google\Model
{
  
  public $resourcePathsGcsUri;

  
  public function setResourcePathsGcsUri($resourcePathsGcsUri)
  {
    $this->resourcePathsGcsUri = $resourcePathsGcsUri;
  }
  
  public function getResourcePathsGcsUri()
  {
    return $this->resourcePathsGcsUri;
  }
}


class_alias(DicomFilterConfig::class, 'Google_Service_CloudHealthcare_DicomFilterConfig');
