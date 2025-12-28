<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosLocationData extends \Google\Model
{
  protected $blobstoreLocationType = CloudReliabilityZicyWs3DataplaneProtosBlobstoreLocation::class;
  protected $blobstoreLocationDataType = '';
  protected $childAssetLocationType = CloudReliabilityZicyWs3DataplaneProtosCloudAssetComposition::class;
  protected $childAssetLocationDataType = '';
  protected $directLocationType = CloudReliabilityZicyWs3DataplaneProtosDirectLocationAssignment::class;
  protected $directLocationDataType = '';
  protected $gcpProjectProxyType = CloudReliabilityZicyWs3DataplaneProtosTenantProjectProxy::class;
  protected $gcpProjectProxyDataType = '';
  protected $placerLocationType = CloudReliabilityZicyWs3DataplaneProtosPlacerLocation::class;
  protected $placerLocationDataType = '';
  protected $spannerLocationType = CloudReliabilityZicyWs3DataplaneProtosSpannerLocation::class;
  protected $spannerLocationDataType = '';

  
  public function setBlobstoreLocation(CloudReliabilityZicyWs3DataplaneProtosBlobstoreLocation $blobstoreLocation)
  {
    $this->blobstoreLocation = $blobstoreLocation;
  }
  
  public function getBlobstoreLocation()
  {
    return $this->blobstoreLocation;
  }
  
  public function setChildAssetLocation(CloudReliabilityZicyWs3DataplaneProtosCloudAssetComposition $childAssetLocation)
  {
    $this->childAssetLocation = $childAssetLocation;
  }
  
  public function getChildAssetLocation()
  {
    return $this->childAssetLocation;
  }
  
  public function setDirectLocation(CloudReliabilityZicyWs3DataplaneProtosDirectLocationAssignment $directLocation)
  {
    $this->directLocation = $directLocation;
  }
  
  public function getDirectLocation()
  {
    return $this->directLocation;
  }
  
  public function setGcpProjectProxy(CloudReliabilityZicyWs3DataplaneProtosTenantProjectProxy $gcpProjectProxy)
  {
    $this->gcpProjectProxy = $gcpProjectProxy;
  }
  
  public function getGcpProjectProxy()
  {
    return $this->gcpProjectProxy;
  }
  
  public function setPlacerLocation(CloudReliabilityZicyWs3DataplaneProtosPlacerLocation $placerLocation)
  {
    $this->placerLocation = $placerLocation;
  }
  
  public function getPlacerLocation()
  {
    return $this->placerLocation;
  }
  
  public function setSpannerLocation(CloudReliabilityZicyWs3DataplaneProtosSpannerLocation $spannerLocation)
  {
    $this->spannerLocation = $spannerLocation;
  }
  
  public function getSpannerLocation()
  {
    return $this->spannerLocation;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosLocationData::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosLocationData');
