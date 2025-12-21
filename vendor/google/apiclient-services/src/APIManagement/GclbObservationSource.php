<?php


namespace Google\Service\APIManagement;

class GclbObservationSource extends \Google\Collection
{
  protected $collection_key = 'pscNetworkConfigs';
  protected $pscNetworkConfigsType = GclbObservationSourcePscNetworkConfig::class;
  protected $pscNetworkConfigsDataType = 'array';

  
  public function setPscNetworkConfigs($pscNetworkConfigs)
  {
    $this->pscNetworkConfigs = $pscNetworkConfigs;
  }
  
  public function getPscNetworkConfigs()
  {
    return $this->pscNetworkConfigs;
  }
}


class_alias(GclbObservationSource::class, 'Google_Service_APIManagement_GclbObservationSource');
