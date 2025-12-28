<?php


namespace Google\Service\Walletobjects;

class GenericClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = GenericClass::class;
  protected $resourceDataType = '';

  
  public function setResource(GenericClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GenericClassAddMessageResponse::class, 'Google_Service_Walletobjects_GenericClassAddMessageResponse');
