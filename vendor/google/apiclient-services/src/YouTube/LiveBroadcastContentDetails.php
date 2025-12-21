<?php


namespace Google\Service\YouTube;

class LiveBroadcastContentDetails extends \Google\Model
{
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsTypeUnspecified = 'closedCaptionsTypeUnspecified';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsDisabled = 'closedCaptionsDisabled';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsHttpPost = 'closedCaptionsHttpPost';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsEmbedded = 'closedCaptionsEmbedded';
  public const LATENCY_PREFERENCE_latencyPreferenceUnspecified = 'latencyPreferenceUnspecified';
  
  public const LATENCY_PREFERENCE_normal = 'normal';
  
  public const LATENCY_PREFERENCE_low = 'low';
  
  public const LATENCY_PREFERENCE_ultraLow = 'ultraLow';
  public const PROJECTION_projectionUnspecified = 'projectionUnspecified';
  public const PROJECTION_rectangular = 'rectangular';
  public const PROJECTION_value_360 = '360';
  public const PROJECTION_mesh = 'mesh';
  public const STEREO_LAYOUT_stereoLayoutUnspecified = 'stereoLayoutUnspecified';
  public const STEREO_LAYOUT_mono = 'mono';
  public const STEREO_LAYOUT_leftRight = 'leftRight';
  public const STEREO_LAYOUT_topBottom = 'topBottom';
  
  public $boundStreamId;
  
  public $boundStreamLastUpdateTimeMs;
  
  public $closedCaptionsType;
  
  public $enableAutoStart;
  
  public $enableAutoStop;
  
  public $enableClosedCaptions;
  
  public $enableContentEncryption;
  
  public $enableDvr;
  
  public $enableEmbed;
  
  public $enableLowLatency;
  
  public $latencyPreference;
  
  public $mesh;
  protected $monitorStreamType = MonitorStreamInfo::class;
  protected $monitorStreamDataType = '';
  
  public $projection;
  
  public $recordFromStart;
  
  public $startWithSlate;
  
  public $stereoLayout;

  
  public function setBoundStreamId($boundStreamId)
  {
    $this->boundStreamId = $boundStreamId;
  }
  
  public function getBoundStreamId()
  {
    return $this->boundStreamId;
  }
  
  public function setBoundStreamLastUpdateTimeMs($boundStreamLastUpdateTimeMs)
  {
    $this->boundStreamLastUpdateTimeMs = $boundStreamLastUpdateTimeMs;
  }
  
  public function getBoundStreamLastUpdateTimeMs()
  {
    return $this->boundStreamLastUpdateTimeMs;
  }
  
  public function setClosedCaptionsType($closedCaptionsType)
  {
    $this->closedCaptionsType = $closedCaptionsType;
  }
  
  public function getClosedCaptionsType()
  {
    return $this->closedCaptionsType;
  }
  
  public function setEnableAutoStart($enableAutoStart)
  {
    $this->enableAutoStart = $enableAutoStart;
  }
  
  public function getEnableAutoStart()
  {
    return $this->enableAutoStart;
  }
  
  public function setEnableAutoStop($enableAutoStop)
  {
    $this->enableAutoStop = $enableAutoStop;
  }
  
  public function getEnableAutoStop()
  {
    return $this->enableAutoStop;
  }
  
  public function setEnableClosedCaptions($enableClosedCaptions)
  {
    $this->enableClosedCaptions = $enableClosedCaptions;
  }
  
  public function getEnableClosedCaptions()
  {
    return $this->enableClosedCaptions;
  }
  
  public function setEnableContentEncryption($enableContentEncryption)
  {
    $this->enableContentEncryption = $enableContentEncryption;
  }
  
  public function getEnableContentEncryption()
  {
    return $this->enableContentEncryption;
  }
  
  public function setEnableDvr($enableDvr)
  {
    $this->enableDvr = $enableDvr;
  }
  
  public function getEnableDvr()
  {
    return $this->enableDvr;
  }
  
  public function setEnableEmbed($enableEmbed)
  {
    $this->enableEmbed = $enableEmbed;
  }
  
  public function getEnableEmbed()
  {
    return $this->enableEmbed;
  }
  
  public function setEnableLowLatency($enableLowLatency)
  {
    $this->enableLowLatency = $enableLowLatency;
  }
  
  public function getEnableLowLatency()
  {
    return $this->enableLowLatency;
  }
  
  public function setLatencyPreference($latencyPreference)
  {
    $this->latencyPreference = $latencyPreference;
  }
  
  public function getLatencyPreference()
  {
    return $this->latencyPreference;
  }
  
  public function setMesh($mesh)
  {
    $this->mesh = $mesh;
  }
  
  public function getMesh()
  {
    return $this->mesh;
  }
  
  public function setMonitorStream(MonitorStreamInfo $monitorStream)
  {
    $this->monitorStream = $monitorStream;
  }
  
  public function getMonitorStream()
  {
    return $this->monitorStream;
  }
  
  public function setProjection($projection)
  {
    $this->projection = $projection;
  }
  
  public function getProjection()
  {
    return $this->projection;
  }
  
  public function setRecordFromStart($recordFromStart)
  {
    $this->recordFromStart = $recordFromStart;
  }
  
  public function getRecordFromStart()
  {
    return $this->recordFromStart;
  }
  
  public function setStartWithSlate($startWithSlate)
  {
    $this->startWithSlate = $startWithSlate;
  }
  
  public function getStartWithSlate()
  {
    return $this->startWithSlate;
  }
  
  public function setStereoLayout($stereoLayout)
  {
    $this->stereoLayout = $stereoLayout;
  }
  
  public function getStereoLayout()
  {
    return $this->stereoLayout;
  }
}


class_alias(LiveBroadcastContentDetails::class, 'Google_Service_YouTube_LiveBroadcastContentDetails');
