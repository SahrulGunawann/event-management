<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2ScalingConfig extends \Google\Model
{
  
  public $scalingFactor;

  
  public function setScalingFactor($scalingFactor)
  {
    $this->scalingFactor = $scalingFactor;
  }
  
  public function getScalingFactor()
  {
    return $this->scalingFactor;
  }
}


class_alias(GoogleCloudMetastoreV2ScalingConfig::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2ScalingConfig');
