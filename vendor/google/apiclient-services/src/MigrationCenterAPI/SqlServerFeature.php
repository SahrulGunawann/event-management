<?php


namespace Google\Service\MigrationCenterAPI;

class SqlServerFeature extends \Google\Model
{
  
  public $enabled;
  
  public $featureName;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setFeatureName($featureName)
  {
    $this->featureName = $featureName;
  }
  
  public function getFeatureName()
  {
    return $this->featureName;
  }
}


class_alias(SqlServerFeature::class, 'Google_Service_MigrationCenterAPI_SqlServerFeature');
