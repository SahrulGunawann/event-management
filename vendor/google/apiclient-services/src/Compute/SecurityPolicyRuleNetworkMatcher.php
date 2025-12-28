<?php


namespace Google\Service\Compute;

class SecurityPolicyRuleNetworkMatcher extends \Google\Collection
{
  protected $collection_key = 'userDefinedFields';
  
  public $destIpRanges;
  
  public $destPorts;
  
  public $ipProtocols;
  
  public $srcAsns;
  
  public $srcIpRanges;
  
  public $srcPorts;
  
  public $srcRegionCodes;
  protected $userDefinedFieldsType = SecurityPolicyRuleNetworkMatcherUserDefinedFieldMatch::class;
  protected $userDefinedFieldsDataType = 'array';

  
  public function setDestIpRanges($destIpRanges)
  {
    $this->destIpRanges = $destIpRanges;
  }
  
  public function getDestIpRanges()
  {
    return $this->destIpRanges;
  }
  
  public function setDestPorts($destPorts)
  {
    $this->destPorts = $destPorts;
  }
  
  public function getDestPorts()
  {
    return $this->destPorts;
  }
  
  public function setIpProtocols($ipProtocols)
  {
    $this->ipProtocols = $ipProtocols;
  }
  
  public function getIpProtocols()
  {
    return $this->ipProtocols;
  }
  
  public function setSrcAsns($srcAsns)
  {
    $this->srcAsns = $srcAsns;
  }
  
  public function getSrcAsns()
  {
    return $this->srcAsns;
  }
  
  public function setSrcIpRanges($srcIpRanges)
  {
    $this->srcIpRanges = $srcIpRanges;
  }
  
  public function getSrcIpRanges()
  {
    return $this->srcIpRanges;
  }
  
  public function setSrcPorts($srcPorts)
  {
    $this->srcPorts = $srcPorts;
  }
  
  public function getSrcPorts()
  {
    return $this->srcPorts;
  }
  
  public function setSrcRegionCodes($srcRegionCodes)
  {
    $this->srcRegionCodes = $srcRegionCodes;
  }
  
  public function getSrcRegionCodes()
  {
    return $this->srcRegionCodes;
  }
  
  public function setUserDefinedFields($userDefinedFields)
  {
    $this->userDefinedFields = $userDefinedFields;
  }
  
  public function getUserDefinedFields()
  {
    return $this->userDefinedFields;
  }
}


class_alias(SecurityPolicyRuleNetworkMatcher::class, 'Google_Service_Compute_SecurityPolicyRuleNetworkMatcher');
