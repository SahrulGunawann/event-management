<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminHAControlPlaneConfig extends \Google\Model
{
  protected $controlPlaneIpBlockType = VmwareIpBlock::class;
  protected $controlPlaneIpBlockDataType = '';

  
  public function setControlPlaneIpBlock(VmwareIpBlock $controlPlaneIpBlock)
  {
    $this->controlPlaneIpBlock = $controlPlaneIpBlock;
  }
  
  public function getControlPlaneIpBlock()
  {
    return $this->controlPlaneIpBlock;
  }
}


class_alias(VmwareAdminHAControlPlaneConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminHAControlPlaneConfig');
