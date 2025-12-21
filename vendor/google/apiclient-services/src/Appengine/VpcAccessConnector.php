<?php


namespace Google\Service\Appengine;

class VpcAccessConnector extends \Google\Model
{
  public const EGRESS_SETTING_EGRESS_SETTING_UNSPECIFIED = 'EGRESS_SETTING_UNSPECIFIED';
  
  public const EGRESS_SETTING_ALL_TRAFFIC = 'ALL_TRAFFIC';
  
  public const EGRESS_SETTING_PRIVATE_IP_RANGES = 'PRIVATE_IP_RANGES';
  
  public $egressSetting;
  
  public $name;

  
  public function setEgressSetting($egressSetting)
  {
    $this->egressSetting = $egressSetting;
  }
  
  public function getEgressSetting()
  {
    return $this->egressSetting;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(VpcAccessConnector::class, 'Google_Service_Appengine_VpcAccessConnector');
