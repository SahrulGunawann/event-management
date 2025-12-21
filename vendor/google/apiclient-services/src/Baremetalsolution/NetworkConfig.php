<?php


namespace Google\Service\Baremetalsolution;

class NetworkConfig extends \Google\Collection
{
  
  public const BANDWIDTH_BANDWIDTH_UNSPECIFIED = 'BANDWIDTH_UNSPECIFIED';
  
  public const BANDWIDTH_BW_1_GBPS = 'BW_1_GBPS';
  
  public const BANDWIDTH_BW_2_GBPS = 'BW_2_GBPS';
  
  public const BANDWIDTH_BW_5_GBPS = 'BW_5_GBPS';
  
  public const BANDWIDTH_BW_10_GBPS = 'BW_10_GBPS';
  
  public const SERVICE_CIDR_SERVICE_CIDR_UNSPECIFIED = 'SERVICE_CIDR_UNSPECIFIED';
  
  public const SERVICE_CIDR_DISABLED = 'DISABLED';
  
  public const SERVICE_CIDR_HIGH_26 = 'HIGH_26';
  
  public const SERVICE_CIDR_HIGH_27 = 'HIGH_27';
  
  public const SERVICE_CIDR_HIGH_28 = 'HIGH_28';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CLIENT = 'CLIENT';
  
  public const TYPE_PRIVATE = 'PRIVATE';
  protected $collection_key = 'vlanAttachments';
  
  public $bandwidth;
  
  public $cidr;
  
  public $gcpService;
  
  public $id;
  
  public $jumboFramesEnabled;
  
  public $name;
  
  public $serviceCidr;
  
  public $type;
  
  public $userNote;
  protected $vlanAttachmentsType = IntakeVlanAttachment::class;
  protected $vlanAttachmentsDataType = 'array';
  
  public $vlanSameProject;
  
  public $vrf;

  
  public function setBandwidth($bandwidth)
  {
    $this->bandwidth = $bandwidth;
  }
  
  public function getBandwidth()
  {
    return $this->bandwidth;
  }
  
  public function setCidr($cidr)
  {
    $this->cidr = $cidr;
  }
  
  public function getCidr()
  {
    return $this->cidr;
  }
  
  public function setGcpService($gcpService)
  {
    $this->gcpService = $gcpService;
  }
  
  public function getGcpService()
  {
    return $this->gcpService;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJumboFramesEnabled($jumboFramesEnabled)
  {
    $this->jumboFramesEnabled = $jumboFramesEnabled;
  }
  
  public function getJumboFramesEnabled()
  {
    return $this->jumboFramesEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceCidr($serviceCidr)
  {
    $this->serviceCidr = $serviceCidr;
  }
  
  public function getServiceCidr()
  {
    return $this->serviceCidr;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserNote($userNote)
  {
    $this->userNote = $userNote;
  }
  
  public function getUserNote()
  {
    return $this->userNote;
  }
  
  public function setVlanAttachments($vlanAttachments)
  {
    $this->vlanAttachments = $vlanAttachments;
  }
  
  public function getVlanAttachments()
  {
    return $this->vlanAttachments;
  }
  
  public function setVlanSameProject($vlanSameProject)
  {
    $this->vlanSameProject = $vlanSameProject;
  }
  
  public function getVlanSameProject()
  {
    return $this->vlanSameProject;
  }
  
  public function setVrf($vrf)
  {
    $this->vrf = $vrf;
  }
  
  public function getVrf()
  {
    return $this->vrf;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_Baremetalsolution_NetworkConfig');
