<?php


namespace Google\Service\Dataflow;

class SourceSplitShard extends \Google\Model
{
  
  public const DERIVATION_MODE_SOURCE_DERIVATION_MODE_UNKNOWN = 'SOURCE_DERIVATION_MODE_UNKNOWN';
  
  public const DERIVATION_MODE_SOURCE_DERIVATION_MODE_INDEPENDENT = 'SOURCE_DERIVATION_MODE_INDEPENDENT';
  
  public const DERIVATION_MODE_SOURCE_DERIVATION_MODE_CHILD_OF_CURRENT = 'SOURCE_DERIVATION_MODE_CHILD_OF_CURRENT';
  
  public const DERIVATION_MODE_SOURCE_DERIVATION_MODE_SIBLING_OF_CURRENT = 'SOURCE_DERIVATION_MODE_SIBLING_OF_CURRENT';
  
  public $derivationMode;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setDerivationMode($derivationMode)
  {
    $this->derivationMode = $derivationMode;
  }
  
  public function getDerivationMode()
  {
    return $this->derivationMode;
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


class_alias(SourceSplitShard::class, 'Google_Service_Dataflow_SourceSplitShard');
