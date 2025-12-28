<?php


namespace Google\Service\Walletobjects;

class TransitObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = TransitObject::class;
  protected $resourceDataType = '';

  
  public function setResource(TransitObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(TransitObjectAddMessageResponse::class, 'Google_Service_Walletobjects_TransitObjectAddMessageResponse');
