<?php


namespace Google\Service\AppHub;

class ExtendedMetadata extends \Google\Model
{
  
  public $metadataStruct;

  
  public function setMetadataStruct($metadataStruct)
  {
    $this->metadataStruct = $metadataStruct;
  }
  
  public function getMetadataStruct()
  {
    return $this->metadataStruct;
  }
}


class_alias(ExtendedMetadata::class, 'Google_Service_AppHub_ExtendedMetadata');
