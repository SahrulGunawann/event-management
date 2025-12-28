<?php


namespace Google\Service\Walletobjects;

class EventTicketClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = EventTicketClass::class;
  protected $resourceDataType = '';

  
  public function setResource(EventTicketClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(EventTicketClassAddMessageResponse::class, 'Google_Service_Walletobjects_EventTicketClassAddMessageResponse');
