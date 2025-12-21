<?php


namespace Google\Service\SemanticTile;

class FeatureTile extends \Google\Collection
{
  protected $collection_key = 'providers';
  protected $coordinatesType = TileCoordinates::class;
  protected $coordinatesDataType = '';
  protected $featuresType = Feature::class;
  protected $featuresDataType = 'array';
  public $name;
  protected $providersType = ProviderInfo::class;
  protected $providersDataType = 'array';
  public $status;
  public $versionId;

  
  public function setCoordinates(TileCoordinates $coordinates)
  {
    $this->coordinates = $coordinates;
  }
  
  public function getCoordinates()
  {
    return $this->coordinates;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  
  public function setProviders($providers)
  {
    $this->providers = $providers;
  }
  
  public function getProviders()
  {
    return $this->providers;
  }
  public function setStatus($status)
  {
    $this->status = $status;
  }
  public function getStatus()
  {
    return $this->status;
  }
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(FeatureTile::class, 'Google_Service_SemanticTile_FeatureTile');
