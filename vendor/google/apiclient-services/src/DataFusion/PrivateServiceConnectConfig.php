<?php


namespace Google\Service\DataFusion;

class PrivateServiceConnectConfig extends \Google\Model
{
  
  public $effectiveUnreachableCidrBlock;
  
  public $networkAttachment;
  
  public $unreachableCidrBlock;

  
  public function setEffectiveUnreachableCidrBlock($effectiveUnreachableCidrBlock)
  {
    $this->effectiveUnreachableCidrBlock = $effectiveUnreachableCidrBlock;
  }
  
  public function getEffectiveUnreachableCidrBlock()
  {
    return $this->effectiveUnreachableCidrBlock;
  }
  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
  
  public function setUnreachableCidrBlock($unreachableCidrBlock)
  {
    $this->unreachableCidrBlock = $unreachableCidrBlock;
  }
  
  public function getUnreachableCidrBlock()
  {
    return $this->unreachableCidrBlock;
  }
}


class_alias(PrivateServiceConnectConfig::class, 'Google_Service_DataFusion_PrivateServiceConnectConfig');
