<?php


namespace Google\Service\Spanner;

class PartialResultSet extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $chunkedValue;
  
  public $last;
  protected $metadataType = ResultSetMetadata::class;
  protected $metadataDataType = '';
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  
  public $resumeToken;
  protected $statsType = ResultSetStats::class;
  protected $statsDataType = '';
  
  public $values;

  
  public function setChunkedValue($chunkedValue)
  {
    $this->chunkedValue = $chunkedValue;
  }
  
  public function getChunkedValue()
  {
    return $this->chunkedValue;
  }
  
  public function setLast($last)
  {
    $this->last = $last;
  }
  
  public function getLast()
  {
    return $this->last;
  }
  
  public function setMetadata(ResultSetMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setPrecommitToken(MultiplexedSessionPrecommitToken $precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setResumeToken($resumeToken)
  {
    $this->resumeToken = $resumeToken;
  }
  
  public function getResumeToken()
  {
    return $this->resumeToken;
  }
  
  public function setStats(ResultSetStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(PartialResultSet::class, 'Google_Service_Spanner_PartialResultSet');
