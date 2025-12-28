<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1ProcessLinks extends \Google\Collection
{
  protected $collection_key = 'links';
  protected $linksType = GoogleCloudDatacatalogLineageV1ProcessLinkInfo::class;
  protected $linksDataType = 'array';
  
  public $process;

  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setProcess($process)
  {
    $this->process = $process;
  }
  
  public function getProcess()
  {
    return $this->process;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1ProcessLinks::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1ProcessLinks');
