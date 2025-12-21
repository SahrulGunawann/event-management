<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class LocationData extends \Google\Model
{
  protected $blobstoreLocationType = BlobstoreLocation::class;
  protected $blobstoreLocationDataType = '';
  protected $childAssetLocationType = CloudAssetComposition::class;
  protected $childAssetLocationDataType = '';
  protected $directLocationType = DirectLocationAssignment::class;
  protected $directLocationDataType = '';
  protected $gcpProjectProxyType = TenantProjectProxy::class;
  protected $gcpProjectProxyDataType = '';
  protected $placerLocationType = PlacerLocation::class;
  protected $placerLocationDataType = '';
  protected $spannerLocationType = SpannerLocation::class;
  protected $spannerLocationDataType = '';

  
  public function setBlobstoreLocation(BlobstoreLocation $blobstoreLocation)
  {
    $this->blobstoreLocation = $blobstoreLocation;
  }
  
  public function getBlobstoreLocation()
  {
    return $this->blobstoreLocation;
  }
  
  public function setChildAssetLocation(CloudAssetComposition $childAssetLocation)
  {
    $this->childAssetLocation = $childAssetLocation;
  }
  
  public function getChildAssetLocation()
  {
    return $this->childAssetLocation;
  }
  
  public function setDirectLocation(DirectLocationAssignment $directLocation)
  {
    $this->directLocation = $directLocation;
  }
  
  public function getDirectLocation()
  {
    return $this->directLocation;
  }
  
  public function setGcpProjectProxy(TenantProjectProxy $gcpProjectProxy)
  {
    $this->gcpProjectProxy = $gcpProjectProxy;
  }
  
  public function getGcpProjectProxy()
  {
    return $this->gcpProjectProxy;
  }
  
  public function setPlacerLocation(PlacerLocation $placerLocation)
  {
    $this->placerLocation = $placerLocation;
  }
  
  public function getPlacerLocation()
  {
    return $this->placerLocation;
  }
  
  public function setSpannerLocation(SpannerLocation $spannerLocation)
  {
    $this->spannerLocation = $spannerLocation;
  }
  
  public function getSpannerLocation()
  {
    return $this->spannerLocation;
  }
}


class_alias(LocationData::class, 'Google_Service_CloudMemorystoreforMemcached_LocationData');
