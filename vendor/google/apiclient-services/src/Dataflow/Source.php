<?php


namespace Google\Service\Dataflow;

class Source extends \Google\Collection
{
  protected $collection_key = 'baseSpecs';
  
  public $baseSpecs;
  
  public $codec;
  
  public $doesNotNeedSplitting;
  protected $metadataType = SourceMetadata::class;
  protected $metadataDataType = '';
  
  public $spec;

  
  public function setBaseSpecs($baseSpecs)
  {
    $this->baseSpecs = $baseSpecs;
  }
  
  public function getBaseSpecs()
  {
    return $this->baseSpecs;
  }
  
  public function setCodec($codec)
  {
    $this->codec = $codec;
  }
  
  public function getCodec()
  {
    return $this->codec;
  }
  
  public function setDoesNotNeedSplitting($doesNotNeedSplitting)
  {
    $this->doesNotNeedSplitting = $doesNotNeedSplitting;
  }
  
  public function getDoesNotNeedSplitting()
  {
    return $this->doesNotNeedSplitting;
  }
  
  public function setMetadata(SourceMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(Source::class, 'Google_Service_Dataflow_Source');
