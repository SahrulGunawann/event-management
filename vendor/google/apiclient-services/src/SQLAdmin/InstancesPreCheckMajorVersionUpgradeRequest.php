<?php


namespace Google\Service\SQLAdmin;

class InstancesPreCheckMajorVersionUpgradeRequest extends \Google\Model
{
  protected $preCheckMajorVersionUpgradeContextType = PreCheckMajorVersionUpgradeContext::class;
  protected $preCheckMajorVersionUpgradeContextDataType = '';

  
  public function setPreCheckMajorVersionUpgradeContext(PreCheckMajorVersionUpgradeContext $preCheckMajorVersionUpgradeContext)
  {
    $this->preCheckMajorVersionUpgradeContext = $preCheckMajorVersionUpgradeContext;
  }
  
  public function getPreCheckMajorVersionUpgradeContext()
  {
    return $this->preCheckMajorVersionUpgradeContext;
  }
}


class_alias(InstancesPreCheckMajorVersionUpgradeRequest::class, 'Google_Service_SQLAdmin_InstancesPreCheckMajorVersionUpgradeRequest');
