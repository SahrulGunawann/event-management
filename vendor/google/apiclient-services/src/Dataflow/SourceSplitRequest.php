<?php


namespace Google\Service\Dataflow;

class SourceSplitRequest extends \Google\Model
{
  protected $optionsType = SourceSplitOptions::class;
  protected $optionsDataType = '';
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setOptions(SourceSplitOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SourceSplitRequest::class, 'Google_Service_Dataflow_SourceSplitRequest');
