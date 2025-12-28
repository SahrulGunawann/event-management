<?php


namespace Google\Service\Dataflow;

class SourceGetMetadataRequest extends \Google\Model
{
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SourceGetMetadataRequest::class, 'Google_Service_Dataflow_SourceGetMetadataRequest');
