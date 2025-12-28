<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoEventExecutionInfoReplayInfo extends \Google\Collection
{
  public const REPLAY_MODE_REPLAY_MODE_UNSPECIFIED = 'REPLAY_MODE_UNSPECIFIED';
  
  public const REPLAY_MODE_REPLAY_MODE_FROM_BEGINNING = 'REPLAY_MODE_FROM_BEGINNING';
  
  public const REPLAY_MODE_REPLAY_MODE_POINT_OF_FAILURE = 'REPLAY_MODE_POINT_OF_FAILURE';
  protected $collection_key = 'replayedExecutionInfoIds';
  
  public $originalExecutionInfoId;
  
  public $replayMode;
  
  public $replayReason;
  
  public $replayedExecutionInfoIds;

  
  public function setOriginalExecutionInfoId($originalExecutionInfoId)
  {
    $this->originalExecutionInfoId = $originalExecutionInfoId;
  }
  
  public function getOriginalExecutionInfoId()
  {
    return $this->originalExecutionInfoId;
  }
  
  public function setReplayMode($replayMode)
  {
    $this->replayMode = $replayMode;
  }
  
  public function getReplayMode()
  {
    return $this->replayMode;
  }
  
  public function setReplayReason($replayReason)
  {
    $this->replayReason = $replayReason;
  }
  
  public function getReplayReason()
  {
    return $this->replayReason;
  }
  
  public function setReplayedExecutionInfoIds($replayedExecutionInfoIds)
  {
    $this->replayedExecutionInfoIds = $replayedExecutionInfoIds;
  }
  
  public function getReplayedExecutionInfoIds()
  {
    return $this->replayedExecutionInfoIds;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoEventExecutionInfoReplayInfo::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoEventExecutionInfoReplayInfo');
