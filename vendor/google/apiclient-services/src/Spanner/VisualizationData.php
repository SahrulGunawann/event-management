<?php


namespace Google\Service\Spanner;

class VisualizationData extends \Google\Collection
{
  
  public const KEY_UNIT_KEY_UNIT_UNSPECIFIED = 'KEY_UNIT_UNSPECIFIED';
  
  public const KEY_UNIT_KEY = 'KEY';
  
  public const KEY_UNIT_CHUNK = 'CHUNK';
  protected $collection_key = 'prefixNodes';
  
  public $dataSourceEndToken;
  
  public $dataSourceSeparatorToken;
  protected $diagnosticMessagesType = DiagnosticMessage::class;
  protected $diagnosticMessagesDataType = 'array';
  
  public $endKeyStrings;
  
  public $hasPii;
  
  public $indexedKeys;
  
  public $keySeparator;
  
  public $keyUnit;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $prefixNodesType = PrefixNode::class;
  protected $prefixNodesDataType = 'array';

  
  public function setDataSourceEndToken($dataSourceEndToken)
  {
    $this->dataSourceEndToken = $dataSourceEndToken;
  }
  
  public function getDataSourceEndToken()
  {
    return $this->dataSourceEndToken;
  }
  
  public function setDataSourceSeparatorToken($dataSourceSeparatorToken)
  {
    $this->dataSourceSeparatorToken = $dataSourceSeparatorToken;
  }
  
  public function getDataSourceSeparatorToken()
  {
    return $this->dataSourceSeparatorToken;
  }
  
  public function setDiagnosticMessages($diagnosticMessages)
  {
    $this->diagnosticMessages = $diagnosticMessages;
  }
  
  public function getDiagnosticMessages()
  {
    return $this->diagnosticMessages;
  }
  
  public function setEndKeyStrings($endKeyStrings)
  {
    $this->endKeyStrings = $endKeyStrings;
  }
  
  public function getEndKeyStrings()
  {
    return $this->endKeyStrings;
  }
  
  public function setHasPii($hasPii)
  {
    $this->hasPii = $hasPii;
  }
  
  public function getHasPii()
  {
    return $this->hasPii;
  }
  
  public function setIndexedKeys($indexedKeys)
  {
    $this->indexedKeys = $indexedKeys;
  }
  
  public function getIndexedKeys()
  {
    return $this->indexedKeys;
  }
  
  public function setKeySeparator($keySeparator)
  {
    $this->keySeparator = $keySeparator;
  }
  
  public function getKeySeparator()
  {
    return $this->keySeparator;
  }
  
  public function setKeyUnit($keyUnit)
  {
    $this->keyUnit = $keyUnit;
  }
  
  public function getKeyUnit()
  {
    return $this->keyUnit;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setPrefixNodes($prefixNodes)
  {
    $this->prefixNodes = $prefixNodes;
  }
  
  public function getPrefixNodes()
  {
    return $this->prefixNodes;
  }
}


class_alias(VisualizationData::class, 'Google_Service_Spanner_VisualizationData');
