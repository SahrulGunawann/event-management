<?php


namespace Google\Service\Walletobjects;

class FlightClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = FlightClass::class;
  protected $resourceDataType = '';

  
  public function setResource(FlightClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(FlightClassAddMessageResponse::class, 'Google_Service_Walletobjects_FlightClassAddMessageResponse');
