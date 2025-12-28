<?php


namespace Google\Service\Baremetalsolution;

class NfsShare extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONED = 'PROVISIONED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  
  public const STORAGE_TYPE_SSD = 'SSD';
  
  public const STORAGE_TYPE_HDD = 'HDD';
  protected $collection_key = 'allowedClients';
  protected $allowedClientsType = AllowedClient::class;
  protected $allowedClientsDataType = 'array';
  
  public $id;
  
  public $labels;
  
  public $name;
  
  public $nfsShareId;
  
  public $pod;
  
  public $requestedSizeGib;
  
  public $state;
  
  public $storageType;
  
  public $volume;

  
  public function setAllowedClients($allowedClients)
  {
    $this->allowedClients = $allowedClients;
  }
  
  public function getAllowedClients()
  {
    return $this->allowedClients;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNfsShareId($nfsShareId)
  {
    $this->nfsShareId = $nfsShareId;
  }
  
  public function getNfsShareId()
  {
    return $this->nfsShareId;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setRequestedSizeGib($requestedSizeGib)
  {
    $this->requestedSizeGib = $requestedSizeGib;
  }
  
  public function getRequestedSizeGib()
  {
    return $this->requestedSizeGib;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageType($storageType)
  {
    $this->storageType = $storageType;
  }
  
  public function getStorageType()
  {
    return $this->storageType;
  }
  
  public function setVolume($volume)
  {
    $this->volume = $volume;
  }
  
  public function getVolume()
  {
    return $this->volume;
  }
}


class_alias(NfsShare::class, 'Google_Service_Baremetalsolution_NfsShare');
