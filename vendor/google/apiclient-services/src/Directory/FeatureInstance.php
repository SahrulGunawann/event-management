<?php


namespace Google\Service\Directory;

class FeatureInstance extends \Google\Model
{
  protected $featureType = Feature::class;
  protected $featureDataType = '';

  
  public function setFeature(Feature $feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
}


class_alias(FeatureInstance::class, 'Google_Service_Directory_FeatureInstance');
