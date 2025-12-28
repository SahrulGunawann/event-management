<?php


namespace Google\Service\Walletobjects;

class TransitClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = TransitClass::class;
  protected $resourceDataType = '';

  
  public function setResource(TransitClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(TransitClassAddMessageResponse::class, 'Google_Service_Walletobjects_TransitClassAddMessageResponse');
