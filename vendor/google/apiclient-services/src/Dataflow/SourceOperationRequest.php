<?php


namespace Google\Service\Dataflow;

class SourceOperationRequest extends \Google\Model
{
  protected $getMetadataType = SourceGetMetadataRequest::class;
  protected $getMetadataDataType = '';
  
  public $name;
  
  public $originalName;
  protected $splitType = SourceSplitRequest::class;
  protected $splitDataType = '';
  
  public $stageName;
  
  public $systemName;

  
  public function setGetMetadata(SourceGetMetadataRequest $getMetadata)
  {
    $this->getMetadata = $getMetadata;
  }
  
  public function getGetMetadata()
  {
    return $this->getMetadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginalName($originalName)
  {
    $this->originalName = $originalName;
  }
  
  public function getOriginalName()
  {
    return $this->originalName;
  }
  
  public function setSplit(SourceSplitRequest $split)
  {
    $this->split = $split;
  }
  
  public function getSplit()
  {
    return $this->split;
  }
  
  public function setStageName($stageName)
  {
    $this->stageName = $stageName;
  }
  
  public function getStageName()
  {
    return $this->stageName;
  }
  
  public function setSystemName($systemName)
  {
    $this->systemName = $systemName;
  }
  
  public function getSystemName()
  {
    return $this->systemName;
  }
}


class_alias(SourceOperationRequest::class, 'Google_Service_Dataflow_SourceOperationRequest');
