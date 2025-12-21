<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1LineageEvent extends \Google\Collection
{
  protected $collection_key = 'links';
  
  public $endTime;
  protected $linksType = GoogleCloudDatacatalogLineageV1EventLink::class;
  protected $linksDataType = 'array';
  
  public $name;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1LineageEvent::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1LineageEvent');
