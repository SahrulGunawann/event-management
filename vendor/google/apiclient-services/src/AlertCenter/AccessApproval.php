<?php


namespace Google\Service\AlertCenter;

class AccessApproval extends \Google\Collection
{
  protected $collection_key = 'tickets';
  
  public $justificationReason;
  
  public $officeLocation;
  
  public $products;
  
  public $requestId;
  
  public $scope;
  protected $ticketsType = SupportTicket::class;
  protected $ticketsDataType = 'array';

  
  public function setJustificationReason($justificationReason)
  {
    $this->justificationReason = $justificationReason;
  }
  
  public function getJustificationReason()
  {
    return $this->justificationReason;
  }
  
  public function setOfficeLocation($officeLocation)
  {
    $this->officeLocation = $officeLocation;
  }
  
  public function getOfficeLocation()
  {
    return $this->officeLocation;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setTickets($tickets)
  {
    $this->tickets = $tickets;
  }
  
  public function getTickets()
  {
    return $this->tickets;
  }
}


class_alias(AccessApproval::class, 'Google_Service_AlertCenter_AccessApproval');
