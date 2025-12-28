<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1betaOrgPolicyViolationsPreview extends \Google\Collection
{
  
  public const STATE_PREVIEW_STATE_UNSPECIFIED = 'PREVIEW_STATE_UNSPECIFIED';
  
  public const STATE_PREVIEW_PENDING = 'PREVIEW_PENDING';
  
  public const STATE_PREVIEW_RUNNING = 'PREVIEW_RUNNING';
  
  public const STATE_PREVIEW_SUCCEEDED = 'PREVIEW_SUCCEEDED';
  
  public const STATE_PREVIEW_FAILED = 'PREVIEW_FAILED';
  protected $collection_key = 'customConstraints';
  
  public $createTime;
  
  public $customConstraints;
  
  public $name;
  protected $overlayType = GoogleCloudPolicysimulatorV1betaOrgPolicyOverlay::class;
  protected $overlayDataType = '';
  protected $resourceCountsType = GoogleCloudPolicysimulatorV1betaOrgPolicyViolationsPreviewResourceCounts::class;
  protected $resourceCountsDataType = '';
  
  public $state;
  
  public $violationsCount;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomConstraints($customConstraints)
  {
    $this->customConstraints = $customConstraints;
  }
  
  public function getCustomConstraints()
  {
    return $this->customConstraints;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOverlay(GoogleCloudPolicysimulatorV1betaOrgPolicyOverlay $overlay)
  {
    $this->overlay = $overlay;
  }
  
  public function getOverlay()
  {
    return $this->overlay;
  }
  
  public function setResourceCounts(GoogleCloudPolicysimulatorV1betaOrgPolicyViolationsPreviewResourceCounts $resourceCounts)
  {
    $this->resourceCounts = $resourceCounts;
  }
  
  public function getResourceCounts()
  {
    return $this->resourceCounts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setViolationsCount($violationsCount)
  {
    $this->violationsCount = $violationsCount;
  }
  
  public function getViolationsCount()
  {
    return $this->violationsCount;
  }
}


class_alias(GoogleCloudPolicysimulatorV1betaOrgPolicyViolationsPreview::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1betaOrgPolicyViolationsPreview');
