<?php


namespace Google\Service\Container;

class SecurityBulletinEvent extends \Google\Collection
{
  protected $collection_key = 'patchedVersions';
  
  public $affectedSupportedMinors;
  
  public $briefDescription;
  
  public $bulletinId;
  
  public $bulletinUri;
  
  public $cveIds;
  
  public $manualStepsRequired;
  
  public $mitigatedVersions;
  
  public $patchedVersions;
  
  public $resourceTypeAffected;
  
  public $severity;
  
  public $suggestedUpgradeTarget;

  
  public function setAffectedSupportedMinors($affectedSupportedMinors)
  {
    $this->affectedSupportedMinors = $affectedSupportedMinors;
  }
  
  public function getAffectedSupportedMinors()
  {
    return $this->affectedSupportedMinors;
  }
  
  public function setBriefDescription($briefDescription)
  {
    $this->briefDescription = $briefDescription;
  }
  
  public function getBriefDescription()
  {
    return $this->briefDescription;
  }
  
  public function setBulletinId($bulletinId)
  {
    $this->bulletinId = $bulletinId;
  }
  
  public function getBulletinId()
  {
    return $this->bulletinId;
  }
  
  public function setBulletinUri($bulletinUri)
  {
    $this->bulletinUri = $bulletinUri;
  }
  
  public function getBulletinUri()
  {
    return $this->bulletinUri;
  }
  
  public function setCveIds($cveIds)
  {
    $this->cveIds = $cveIds;
  }
  
  public function getCveIds()
  {
    return $this->cveIds;
  }
  
  public function setManualStepsRequired($manualStepsRequired)
  {
    $this->manualStepsRequired = $manualStepsRequired;
  }
  
  public function getManualStepsRequired()
  {
    return $this->manualStepsRequired;
  }
  
  public function setMitigatedVersions($mitigatedVersions)
  {
    $this->mitigatedVersions = $mitigatedVersions;
  }
  
  public function getMitigatedVersions()
  {
    return $this->mitigatedVersions;
  }
  
  public function setPatchedVersions($patchedVersions)
  {
    $this->patchedVersions = $patchedVersions;
  }
  
  public function getPatchedVersions()
  {
    return $this->patchedVersions;
  }
  
  public function setResourceTypeAffected($resourceTypeAffected)
  {
    $this->resourceTypeAffected = $resourceTypeAffected;
  }
  
  public function getResourceTypeAffected()
  {
    return $this->resourceTypeAffected;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSuggestedUpgradeTarget($suggestedUpgradeTarget)
  {
    $this->suggestedUpgradeTarget = $suggestedUpgradeTarget;
  }
  
  public function getSuggestedUpgradeTarget()
  {
    return $this->suggestedUpgradeTarget;
  }
}


class_alias(SecurityBulletinEvent::class, 'Google_Service_Container_SecurityBulletinEvent');
