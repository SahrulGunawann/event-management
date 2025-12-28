<?php


namespace Google\Service\Spanner;

class CommitResponse extends \Google\Model
{
  protected $commitStatsType = CommitStats::class;
  protected $commitStatsDataType = '';
  
  public $commitTimestamp;
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  
  public $snapshotTimestamp;

  
  public function setCommitStats(CommitStats $commitStats)
  {
    $this->commitStats = $commitStats;
  }
  
  public function getCommitStats()
  {
    return $this->commitStats;
  }
  
  public function setCommitTimestamp($commitTimestamp)
  {
    $this->commitTimestamp = $commitTimestamp;
  }
  
  public function getCommitTimestamp()
  {
    return $this->commitTimestamp;
  }
  
  public function setPrecommitToken(MultiplexedSessionPrecommitToken $precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setSnapshotTimestamp($snapshotTimestamp)
  {
    $this->snapshotTimestamp = $snapshotTimestamp;
  }
  
  public function getSnapshotTimestamp()
  {
    return $this->snapshotTimestamp;
  }
}


class_alias(CommitResponse::class, 'Google_Service_Spanner_CommitResponse');
