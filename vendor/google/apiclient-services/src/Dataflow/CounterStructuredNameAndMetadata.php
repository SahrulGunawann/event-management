<?php


namespace Google\Service\Dataflow;

class CounterStructuredNameAndMetadata extends \Google\Model
{
  protected $metadataType = CounterMetadata::class;
  protected $metadataDataType = '';
  protected $nameType = CounterStructuredName::class;
  protected $nameDataType = '';

  
  public function setMetadata(CounterMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName(CounterStructuredName $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CounterStructuredNameAndMetadata::class, 'Google_Service_Dataflow_CounterStructuredNameAndMetadata');
