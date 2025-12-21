<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1ProcessOpenLineageRunEventResponse extends \Google\Collection
{
  protected $collection_key = 'lineageEvents';
  
  public $lineageEvents;
  
  public $process;
  
  public $run;

  
  public function setLineageEvents($lineageEvents)
  {
    $this->lineageEvents = $lineageEvents;
  }
  
  public function getLineageEvents()
  {
    return $this->lineageEvents;
  }
  
  public function setProcess($process)
  {
    $this->process = $process;
  }
  
  public function getProcess()
  {
    return $this->process;
  }
  
  public function setRun($run)
  {
    $this->run = $run;
  }
  
  public function getRun()
  {
    return $this->run;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1ProcessOpenLineageRunEventResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1ProcessOpenLineageRunEventResponse');
