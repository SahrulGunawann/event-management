<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewBigQuerySource extends \Google\Collection
{
  protected $collection_key = 'entityIdColumns';
  
  public $entityIdColumns;
  
  public $uri;

  
  public function setEntityIdColumns($entityIdColumns)
  {
    $this->entityIdColumns = $entityIdColumns;
  }
  
  public function getEntityIdColumns()
  {
    return $this->entityIdColumns;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewBigQuerySource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewBigQuerySource');
