<?php


namespace Google\Service\Walletobjects;

class GenericObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = GenericObject::class;
  protected $resourceDataType = '';

  
  public function setResource(GenericObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GenericObjectAddMessageResponse::class, 'Google_Service_Walletobjects_GenericObjectAddMessageResponse');
