<?php


namespace Google\Service\Dataflow;

class SourceGetMetadataResponse extends \Google\Model
{
  protected $metadataType = SourceMetadata::class;
  protected $metadataDataType = '';

  
  public function setMetadata(SourceMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(SourceGetMetadataResponse::class, 'Google_Service_Dataflow_SourceGetMetadataResponse');
