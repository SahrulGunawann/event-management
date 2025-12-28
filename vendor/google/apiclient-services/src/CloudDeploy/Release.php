<?php


namespace Google\Service\CloudDeploy;

class Release extends \Google\Collection
{
  
  public const RENDER_STATE_RENDER_STATE_UNSPECIFIED = 'RENDER_STATE_UNSPECIFIED';
  
  public const RENDER_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const RENDER_STATE_FAILED = 'FAILED';
  
  public const RENDER_STATE_IN_PROGRESS = 'IN_PROGRESS';
  protected $collection_key = 'targetSnapshots';
  
  public $abandoned;
  
  public $annotations;
  protected $buildArtifactsType = BuildArtifact::class;
  protected $buildArtifactsDataType = 'array';
  protected $conditionType = ReleaseCondition::class;
  protected $conditionDataType = '';
  
  public $createTime;
  protected $customTargetTypeSnapshotsType = CustomTargetType::class;
  protected $customTargetTypeSnapshotsDataType = 'array';
  protected $deliveryPipelineSnapshotType = DeliveryPipeline::class;
  protected $deliveryPipelineSnapshotDataType = '';
  
  public $deployParameters;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $renderEndTime;
  
  public $renderStartTime;
  
  public $renderState;
  
  public $skaffoldConfigPath;
  
  public $skaffoldConfigUri;
  
  public $skaffoldVersion;
  protected $targetArtifactsType = TargetArtifact::class;
  protected $targetArtifactsDataType = 'map';
  protected $targetRendersType = TargetRender::class;
  protected $targetRendersDataType = 'map';
  protected $targetSnapshotsType = Target::class;
  protected $targetSnapshotsDataType = 'array';
  protected $toolVersionsType = ToolVersions::class;
  protected $toolVersionsDataType = '';
  
  public $uid;

  
  public function setAbandoned($abandoned)
  {
    $this->abandoned = $abandoned;
  }
  
  public function getAbandoned()
  {
    return $this->abandoned;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBuildArtifacts($buildArtifacts)
  {
    $this->buildArtifacts = $buildArtifacts;
  }
  
  public function getBuildArtifacts()
  {
    return $this->buildArtifacts;
  }
  
  public function setCondition(ReleaseCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomTargetTypeSnapshots($customTargetTypeSnapshots)
  {
    $this->customTargetTypeSnapshots = $customTargetTypeSnapshots;
  }
  
  public function getCustomTargetTypeSnapshots()
  {
    return $this->customTargetTypeSnapshots;
  }
  
  public function setDeliveryPipelineSnapshot(DeliveryPipeline $deliveryPipelineSnapshot)
  {
    $this->deliveryPipelineSnapshot = $deliveryPipelineSnapshot;
  }
  
  public function getDeliveryPipelineSnapshot()
  {
    return $this->deliveryPipelineSnapshot;
  }
  
  public function setDeployParameters($deployParameters)
  {
    $this->deployParameters = $deployParameters;
  }
  
  public function getDeployParameters()
  {
    return $this->deployParameters;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRenderEndTime($renderEndTime)
  {
    $this->renderEndTime = $renderEndTime;
  }
  
  public function getRenderEndTime()
  {
    return $this->renderEndTime;
  }
  
  public function setRenderStartTime($renderStartTime)
  {
    $this->renderStartTime = $renderStartTime;
  }
  
  public function getRenderStartTime()
  {
    return $this->renderStartTime;
  }
  
  public function setRenderState($renderState)
  {
    $this->renderState = $renderState;
  }
  
  public function getRenderState()
  {
    return $this->renderState;
  }
  
  public function setSkaffoldConfigPath($skaffoldConfigPath)
  {
    $this->skaffoldConfigPath = $skaffoldConfigPath;
  }
  
  public function getSkaffoldConfigPath()
  {
    return $this->skaffoldConfigPath;
  }
  
  public function setSkaffoldConfigUri($skaffoldConfigUri)
  {
    $this->skaffoldConfigUri = $skaffoldConfigUri;
  }
  
  public function getSkaffoldConfigUri()
  {
    return $this->skaffoldConfigUri;
  }
  
  public function setSkaffoldVersion($skaffoldVersion)
  {
    $this->skaffoldVersion = $skaffoldVersion;
  }
  
  public function getSkaffoldVersion()
  {
    return $this->skaffoldVersion;
  }
  
  public function setTargetArtifacts($targetArtifacts)
  {
    $this->targetArtifacts = $targetArtifacts;
  }
  
  public function getTargetArtifacts()
  {
    return $this->targetArtifacts;
  }
  
  public function setTargetRenders($targetRenders)
  {
    $this->targetRenders = $targetRenders;
  }
  
  public function getTargetRenders()
  {
    return $this->targetRenders;
  }
  
  public function setTargetSnapshots($targetSnapshots)
  {
    $this->targetSnapshots = $targetSnapshots;
  }
  
  public function getTargetSnapshots()
  {
    return $this->targetSnapshots;
  }
  
  public function setToolVersions(ToolVersions $toolVersions)
  {
    $this->toolVersions = $toolVersions;
  }
  
  public function getToolVersions()
  {
    return $this->toolVersions;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(Release::class, 'Google_Service_CloudDeploy_Release');
