<?php


namespace Google\Service\Compute;

class ResourceStatus extends \Google\Model
{
  protected $effectiveInstanceMetadataType = ResourceStatusEffectiveInstanceMetadata::class;
  protected $effectiveInstanceMetadataDataType = '';
  
  public $physicalHost;
  protected $physicalHostTopologyType = ResourceStatusPhysicalHostTopology::class;
  protected $physicalHostTopologyDataType = '';
  protected $reservationConsumptionInfoType = ResourceStatusReservationConsumptionInfo::class;
  protected $reservationConsumptionInfoDataType = '';
  protected $schedulingType = ResourceStatusScheduling::class;
  protected $schedulingDataType = '';
  protected $upcomingMaintenanceType = UpcomingMaintenance::class;
  protected $upcomingMaintenanceDataType = '';

  
  public function setEffectiveInstanceMetadata(ResourceStatusEffectiveInstanceMetadata $effectiveInstanceMetadata)
  {
    $this->effectiveInstanceMetadata = $effectiveInstanceMetadata;
  }
  
  public function getEffectiveInstanceMetadata()
  {
    return $this->effectiveInstanceMetadata;
  }
  
  public function setPhysicalHost($physicalHost)
  {
    $this->physicalHost = $physicalHost;
  }
  
  public function getPhysicalHost()
  {
    return $this->physicalHost;
  }
  
  public function setPhysicalHostTopology(ResourceStatusPhysicalHostTopology $physicalHostTopology)
  {
    $this->physicalHostTopology = $physicalHostTopology;
  }
  
  public function getPhysicalHostTopology()
  {
    return $this->physicalHostTopology;
  }
  
  public function setReservationConsumptionInfo(ResourceStatusReservationConsumptionInfo $reservationConsumptionInfo)
  {
    $this->reservationConsumptionInfo = $reservationConsumptionInfo;
  }
  
  public function getReservationConsumptionInfo()
  {
    return $this->reservationConsumptionInfo;
  }
  
  public function setScheduling(ResourceStatusScheduling $scheduling)
  {
    $this->scheduling = $scheduling;
  }
  
  public function getScheduling()
  {
    return $this->scheduling;
  }
  
  public function setUpcomingMaintenance(UpcomingMaintenance $upcomingMaintenance)
  {
    $this->upcomingMaintenance = $upcomingMaintenance;
  }
  
  public function getUpcomingMaintenance()
  {
    return $this->upcomingMaintenance;
  }
}


class_alias(ResourceStatus::class, 'Google_Service_Compute_ResourceStatus');
