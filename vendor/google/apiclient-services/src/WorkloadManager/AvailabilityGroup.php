<?php


namespace Google\Service\WorkloadManager;

class AvailabilityGroup extends \Google\Collection
{
  protected $collection_key = 'secondaryServers';
  
  public $databases;
  
  public $name;
  
  public $primaryServer;
  
  public $secondaryServers;

  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryServer($primaryServer)
  {
    $this->primaryServer = $primaryServer;
  }
  
  public function getPrimaryServer()
  {
    return $this->primaryServer;
  }
  
  public function setSecondaryServers($secondaryServers)
  {
    $this->secondaryServers = $secondaryServers;
  }
  
  public function getSecondaryServers()
  {
    return $this->secondaryServers;
  }
}


class_alias(AvailabilityGroup::class, 'Google_Service_WorkloadManager_AvailabilityGroup');
