<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1EventLink extends \Google\Model
{
  protected $sourceType = GoogleCloudDatacatalogLineageV1EntityReference::class;
  protected $sourceDataType = '';
  protected $targetType = GoogleCloudDatacatalogLineageV1EntityReference::class;
  protected $targetDataType = '';

  
  public function setSource(GoogleCloudDatacatalogLineageV1EntityReference $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTarget(GoogleCloudDatacatalogLineageV1EntityReference $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1EventLink::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1EventLink');
