<?php


namespace Google\Service\Dataflow;

class SourceOperationResponse extends \Google\Model
{
  protected $getMetadataType = SourceGetMetadataResponse::class;
  protected $getMetadataDataType = '';
  protected $splitType = SourceSplitResponse::class;
  protected $splitDataType = '';

  
  public function setGetMetadata(SourceGetMetadataResponse $getMetadata)
  {
    $this->getMetadata = $getMetadata;
  }
  
  public function getGetMetadata()
  {
    return $this->getMetadata;
  }
  
  public function setSplit(SourceSplitResponse $split)
  {
    $this->split = $split;
  }
  
  public function getSplit()
  {
    return $this->split;
  }
}


class_alias(SourceOperationResponse::class, 'Google_Service_Dataflow_SourceOperationResponse');
