<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1BatchGetTransformDescriptionsResponse extends \Google\Collection
{
  protected $collection_key = 'transformDescriptions';
  protected $transformDescriptionsType = GoogleCloudDatapipelinesV1TransformDescription::class;
  protected $transformDescriptionsDataType = 'array';

  
  public function setTransformDescriptions($transformDescriptions)
  {
    $this->transformDescriptions = $transformDescriptions;
  }
  
  public function getTransformDescriptions()
  {
    return $this->transformDescriptions;
  }
}


class_alias(GoogleCloudDatapipelinesV1BatchGetTransformDescriptionsResponse::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1BatchGetTransformDescriptionsResponse');
