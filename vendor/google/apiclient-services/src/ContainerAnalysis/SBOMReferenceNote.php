<?php


namespace Google\Service\ContainerAnalysis;

class SBOMReferenceNote extends \Google\Model
{
  
  public $format;
  
  public $version;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SBOMReferenceNote::class, 'Google_Service_ContainerAnalysis_SBOMReferenceNote');
