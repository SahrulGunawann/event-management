<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1CustomWeightsMetadata extends \Google\Collection
{
  protected $collection_key = 'weightedSchemaProperties';
  protected $weightedSchemaPropertiesType = GoogleCloudContentwarehouseV1WeightedSchemaProperty::class;
  protected $weightedSchemaPropertiesDataType = 'array';

  
  public function setWeightedSchemaProperties($weightedSchemaProperties)
  {
    $this->weightedSchemaProperties = $weightedSchemaProperties;
  }
  
  public function getWeightedSchemaProperties()
  {
    return $this->weightedSchemaProperties;
  }
}


class_alias(GoogleCloudContentwarehouseV1CustomWeightsMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1CustomWeightsMetadata');
