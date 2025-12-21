<?php


namespace Google\Service\Testing;

class ClientInfo extends \Google\Collection
{
  protected $collection_key = 'clientInfoDetails';
  protected $clientInfoDetailsType = ClientInfoDetail::class;
  protected $clientInfoDetailsDataType = 'array';
  
  public $name;

  
  public function setClientInfoDetails($clientInfoDetails)
  {
    $this->clientInfoDetails = $clientInfoDetails;
  }
  
  public function getClientInfoDetails()
  {
    return $this->clientInfoDetails;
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


class_alias(ClientInfo::class, 'Google_Service_Testing_ClientInfo');
