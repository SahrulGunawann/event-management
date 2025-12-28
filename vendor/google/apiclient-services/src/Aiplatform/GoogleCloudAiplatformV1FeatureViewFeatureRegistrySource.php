<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewFeatureRegistrySource extends \Google\Collection
{
  protected $collection_key = 'featureGroups';
  protected $featureGroupsType = GoogleCloudAiplatformV1FeatureViewFeatureRegistrySourceFeatureGroup::class;
  protected $featureGroupsDataType = 'array';
  
  public $projectNumber;

  
  public function setFeatureGroups($featureGroups)
  {
    $this->featureGroups = $featureGroups;
  }
  
  public function getFeatureGroups()
  {
    return $this->featureGroups;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewFeatureRegistrySource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewFeatureRegistrySource');
