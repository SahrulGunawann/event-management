<?php


namespace Google\Service\GKEHub;

class MembershipEndpoint extends \Google\Model
{
  protected $applianceClusterType = ApplianceCluster::class;
  protected $applianceClusterDataType = '';
  protected $edgeClusterType = EdgeCluster::class;
  protected $edgeClusterDataType = '';
  protected $gkeClusterType = GkeCluster::class;
  protected $gkeClusterDataType = '';
  
  public $googleManaged;
  protected $kubernetesMetadataType = KubernetesMetadata::class;
  protected $kubernetesMetadataDataType = '';
  protected $kubernetesResourceType = KubernetesResource::class;
  protected $kubernetesResourceDataType = '';
  protected $multiCloudClusterType = MultiCloudCluster::class;
  protected $multiCloudClusterDataType = '';
  protected $onPremClusterType = OnPremCluster::class;
  protected $onPremClusterDataType = '';

  
  public function setApplianceCluster(ApplianceCluster $applianceCluster)
  {
    $this->applianceCluster = $applianceCluster;
  }
  
  public function getApplianceCluster()
  {
    return $this->applianceCluster;
  }
  
  public function setEdgeCluster(EdgeCluster $edgeCluster)
  {
    $this->edgeCluster = $edgeCluster;
  }
  
  public function getEdgeCluster()
  {
    return $this->edgeCluster;
  }
  
  public function setGkeCluster(GkeCluster $gkeCluster)
  {
    $this->gkeCluster = $gkeCluster;
  }
  
  public function getGkeCluster()
  {
    return $this->gkeCluster;
  }
  
  public function setGoogleManaged($googleManaged)
  {
    $this->googleManaged = $googleManaged;
  }
  
  public function getGoogleManaged()
  {
    return $this->googleManaged;
  }
  
  public function setKubernetesMetadata(KubernetesMetadata $kubernetesMetadata)
  {
    $this->kubernetesMetadata = $kubernetesMetadata;
  }
  
  public function getKubernetesMetadata()
  {
    return $this->kubernetesMetadata;
  }
  
  public function setKubernetesResource(KubernetesResource $kubernetesResource)
  {
    $this->kubernetesResource = $kubernetesResource;
  }
  
  public function getKubernetesResource()
  {
    return $this->kubernetesResource;
  }
  
  public function setMultiCloudCluster(MultiCloudCluster $multiCloudCluster)
  {
    $this->multiCloudCluster = $multiCloudCluster;
  }
  
  public function getMultiCloudCluster()
  {
    return $this->multiCloudCluster;
  }
  
  public function setOnPremCluster(OnPremCluster $onPremCluster)
  {
    $this->onPremCluster = $onPremCluster;
  }
  
  public function getOnPremCluster()
  {
    return $this->onPremCluster;
  }
}


class_alias(MembershipEndpoint::class, 'Google_Service_GKEHub_MembershipEndpoint');
