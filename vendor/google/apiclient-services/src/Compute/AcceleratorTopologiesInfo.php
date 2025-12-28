<?php


namespace Google\Service\Compute;

class AcceleratorTopologiesInfo extends \Google\Collection
{
  protected $collection_key = 'acceleratorTopologyInfos';
  protected $acceleratorTopologyInfosType = AcceleratorTopologiesInfoAcceleratorTopologyInfo::class;
  protected $acceleratorTopologyInfosDataType = 'array';

  
  public function setAcceleratorTopologyInfos($acceleratorTopologyInfos)
  {
    $this->acceleratorTopologyInfos = $acceleratorTopologyInfos;
  }
  
  public function getAcceleratorTopologyInfos()
  {
    return $this->acceleratorTopologyInfos;
  }
}


class_alias(AcceleratorTopologiesInfo::class, 'Google_Service_Compute_AcceleratorTopologiesInfo');
