<?php


namespace Google\Service\Walletobjects;

class EventTicketObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = EventTicketObject::class;
  protected $resourceDataType = '';

  
  public function setResource(EventTicketObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(EventTicketObjectAddMessageResponse::class, 'Google_Service_Walletobjects_EventTicketObjectAddMessageResponse');
