<?php


namespace Google\Service\GKEHub;

class CommonFeatureSpec extends \Google\Model
{
  protected $appdevexperienceType = AppDevExperienceFeatureSpec::class;
  protected $appdevexperienceDataType = '';
  protected $clusterupgradeType = ClusterUpgradeFleetSpec::class;
  protected $clusterupgradeDataType = '';
  protected $dataplanev2Type = DataplaneV2FeatureSpec::class;
  protected $dataplanev2DataType = '';
  protected $fleetobservabilityType = FleetObservabilityFeatureSpec::class;
  protected $fleetobservabilityDataType = '';
  protected $multiclusteringressType = MultiClusterIngressFeatureSpec::class;
  protected $multiclusteringressDataType = '';

  
  public function setAppdevexperience(AppDevExperienceFeatureSpec $appdevexperience)
  {
    $this->appdevexperience = $appdevexperience;
  }
  
  public function getAppdevexperience()
  {
    return $this->appdevexperience;
  }
  
  public function setClusterupgrade(ClusterUpgradeFleetSpec $clusterupgrade)
  {
    $this->clusterupgrade = $clusterupgrade;
  }
  
  public function getClusterupgrade()
  {
    return $this->clusterupgrade;
  }
  
  public function setDataplanev2(DataplaneV2FeatureSpec $dataplanev2)
  {
    $this->dataplanev2 = $dataplanev2;
  }
  
  public function getDataplanev2()
  {
    return $this->dataplanev2;
  }
  
  public function setFleetobservability(FleetObservabilityFeatureSpec $fleetobservability)
  {
    $this->fleetobservability = $fleetobservability;
  }
  
  public function getFleetobservability()
  {
    return $this->fleetobservability;
  }
  
  public function setMulticlusteringress(MultiClusterIngressFeatureSpec $multiclusteringress)
  {
    $this->multiclusteringress = $multiclusteringress;
  }
  
  public function getMulticlusteringress()
  {
    return $this->multiclusteringress;
  }
}


class_alias(CommonFeatureSpec::class, 'Google_Service_GKEHub_CommonFeatureSpec');
