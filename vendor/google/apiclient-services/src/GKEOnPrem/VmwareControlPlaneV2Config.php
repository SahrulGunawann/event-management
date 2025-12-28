<?php


namespace Google\Service\GKEOnPrem;

class VmwareControlPlaneV2Config extends \Google\Model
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


class_alias(VmwareControlPlaneV2Config::class, 'Google_Service_GKEOnPrem_VmwareControlPlaneV2Config');
