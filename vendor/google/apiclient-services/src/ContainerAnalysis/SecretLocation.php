<?php


namespace Google\Service\ContainerAnalysis;

class SecretLocation extends \Google\Model
{
  protected $fileLocationType = GrafeasV1FileLocation::class;
  protected $fileLocationDataType = '';

  
  public function setFileLocation(GrafeasV1FileLocation $fileLocation)
  {
    $this->fileLocation = $fileLocation;
  }
  
  public function getFileLocation()
  {
    return $this->fileLocation;
  }
}


class_alias(SecretLocation::class, 'Google_Service_ContainerAnalysis_SecretLocation');
