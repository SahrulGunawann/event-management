<?php


namespace Google\Service\CloudControlsPartnerService;

class EkmConnections extends \Google\Collection
{
  protected $collection_key = 'ekmConnections';
  protected $ekmConnectionsType = EkmConnection::class;
  protected $ekmConnectionsDataType = 'array';
  
  public $name;

  
  public function setEkmConnections($ekmConnections)
  {
    $this->ekmConnections = $ekmConnections;
  }
  
  public function getEkmConnections()
  {
    return $this->ekmConnections;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(EkmConnections::class, 'Google_Service_CloudControlsPartnerService_EkmConnections');
