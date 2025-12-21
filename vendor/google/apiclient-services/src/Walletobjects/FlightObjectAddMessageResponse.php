<?php


namespace Google\Service\Walletobjects;

class FlightObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = FlightObject::class;
  protected $resourceDataType = '';

  
  public function setResource(FlightObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(FlightObjectAddMessageResponse::class, 'Google_Service_Walletobjects_FlightObjectAddMessageResponse');
