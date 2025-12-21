<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadFeatureValuesResponseHeader extends \Google\Collection
{
  protected $collection_key = 'featureDescriptors';
  
  public $entityType;
  protected $featureDescriptorsType = GoogleCloudAiplatformV1ReadFeatureValuesResponseFeatureDescriptor::class;
  protected $featureDescriptorsDataType = 'array';

  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setFeatureDescriptors($featureDescriptors)
  {
    $this->featureDescriptors = $featureDescriptors;
  }
  
  public function getFeatureDescriptors()
  {
    return $this->featureDescriptors;
  }
}


class_alias(GoogleCloudAiplatformV1ReadFeatureValuesResponseHeader::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadFeatureValuesResponseHeader');
