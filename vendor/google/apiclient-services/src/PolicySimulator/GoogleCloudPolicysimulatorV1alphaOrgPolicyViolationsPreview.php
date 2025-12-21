<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreview extends \Google\Collection
{
  protected $collection_key = 'customConstraints';
  
  public $createTime;
  
  public $customConstraints;
  
  public $name;
  protected $overlayType = GoogleCloudPolicysimulatorV1alphaOrgPolicyOverlay::class;
  protected $overlayDataType = '';
  protected $resourceCountsType = GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreviewResourceCounts::class;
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
  
  public function setOverlay(GoogleCloudPolicysimulatorV1alphaOrgPolicyOverlay $overlay)
  {
    $this->overlay = $overlay;
  }
  
  public function getOverlay()
  {
    return $this->overlay;
  }
  
  public function setResourceCounts(GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreviewResourceCounts $resourceCounts)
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


class_alias(GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreview::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreview');
