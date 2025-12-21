<?php


namespace Google\Service\Container;

class NodePoolUpgradeInfo extends \Google\Collection
{
  protected $collection_key = 'upgradeDetails';
  
  public $autoUpgradeStatus;
  
  public $endOfExtendedSupportTimestamp;
  
  public $endOfStandardSupportTimestamp;
  
  public $minorTargetVersion;
  
  public $patchTargetVersion;
  
  public $pausedReason;
  protected $upgradeDetailsType = UpgradeDetails::class;
  protected $upgradeDetailsDataType = 'array';

  
  public function setAutoUpgradeStatus($autoUpgradeStatus)
  {
    $this->autoUpgradeStatus = $autoUpgradeStatus;
  }
  
  public function getAutoUpgradeStatus()
  {
    return $this->autoUpgradeStatus;
  }
  
  public function setEndOfExtendedSupportTimestamp($endOfExtendedSupportTimestamp)
  {
    $this->endOfExtendedSupportTimestamp = $endOfExtendedSupportTimestamp;
  }
  
  public function getEndOfExtendedSupportTimestamp()
  {
    return $this->endOfExtendedSupportTimestamp;
  }
  
  public function setEndOfStandardSupportTimestamp($endOfStandardSupportTimestamp)
  {
    $this->endOfStandardSupportTimestamp = $endOfStandardSupportTimestamp;
  }
  
  public function getEndOfStandardSupportTimestamp()
  {
    return $this->endOfStandardSupportTimestamp;
  }
  
  public function setMinorTargetVersion($minorTargetVersion)
  {
    $this->minorTargetVersion = $minorTargetVersion;
  }
  
  public function getMinorTargetVersion()
  {
    return $this->minorTargetVersion;
  }
  
  public function setPatchTargetVersion($patchTargetVersion)
  {
    $this->patchTargetVersion = $patchTargetVersion;
  }
  
  public function getPatchTargetVersion()
  {
    return $this->patchTargetVersion;
  }
  
  public function setPausedReason($pausedReason)
  {
    $this->pausedReason = $pausedReason;
  }
  
  public function getPausedReason()
  {
    return $this->pausedReason;
  }
  
  public function setUpgradeDetails($upgradeDetails)
  {
    $this->upgradeDetails = $upgradeDetails;
  }
  
  public function getUpgradeDetails()
  {
    return $this->upgradeDetails;
  }
}


class_alias(NodePoolUpgradeInfo::class, 'Google_Service_Container_NodePoolUpgradeInfo');
