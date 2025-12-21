<?php


namespace Google\Service\Spanner;

class ResultSet extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $metadataType = ResultSetMetadata::class;
  protected $metadataDataType = '';
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  
  public $rows;
  protected $statsType = ResultSetStats::class;
  protected $statsDataType = '';

  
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
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setStats(ResultSetStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(ResultSet::class, 'Google_Service_Spanner_ResultSet');
