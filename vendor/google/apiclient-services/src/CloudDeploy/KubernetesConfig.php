<?php


namespace Google\Service\CloudDeploy;

class KubernetesConfig extends \Google\Model
{
  protected $gatewayServiceMeshType = GatewayServiceMesh::class;
  protected $gatewayServiceMeshDataType = '';
  protected $serviceNetworkingType = ServiceNetworking::class;
  protected $serviceNetworkingDataType = '';

  
  public function setGatewayServiceMesh(GatewayServiceMesh $gatewayServiceMesh)
  {
    $this->gatewayServiceMesh = $gatewayServiceMesh;
  }
  
  public function getGatewayServiceMesh()
  {
    return $this->gatewayServiceMesh;
  }
  
  public function setServiceNetworking(ServiceNetworking $serviceNetworking)
  {
    $this->serviceNetworking = $serviceNetworking;
  }
  
  public function getServiceNetworking()
  {
    return $this->serviceNetworking;
  }
}


class_alias(KubernetesConfig::class, 'Google_Service_CloudDeploy_KubernetesConfig');
