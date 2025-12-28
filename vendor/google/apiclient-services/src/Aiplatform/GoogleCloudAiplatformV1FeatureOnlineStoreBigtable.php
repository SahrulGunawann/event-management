<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureOnlineStoreBigtable extends \Google\Model
{
  protected $autoScalingType = GoogleCloudAiplatformV1FeatureOnlineStoreBigtableAutoScaling::class;
  protected $autoScalingDataType = '';
  protected $bigtableMetadataType = GoogleCloudAiplatformV1FeatureOnlineStoreBigtableBigtableMetadata::class;
  protected $bigtableMetadataDataType = '';
  
  public $enableDirectBigtableAccess;
  
  public $zone;

  
  public function setAutoScaling(GoogleCloudAiplatformV1FeatureOnlineStoreBigtableAutoScaling $autoScaling)
  {
    $this->autoScaling = $autoScaling;
  }
  
  public function getAutoScaling()
  {
    return $this->autoScaling;
  }
  
  public function setBigtableMetadata(GoogleCloudAiplatformV1FeatureOnlineStoreBigtableBigtableMetadata $bigtableMetadata)
  {
    $this->bigtableMetadata = $bigtableMetadata;
  }
  
  public function getBigtableMetadata()
  {
    return $this->bigtableMetadata;
  }
  
  public function setEnableDirectBigtableAccess($enableDirectBigtableAccess)
  {
    $this->enableDirectBigtableAccess = $enableDirectBigtableAccess;
  }
  
  public function getEnableDirectBigtableAccess()
  {
    return $this->enableDirectBigtableAccess;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureOnlineStoreBigtable::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureOnlineStoreBigtable');
