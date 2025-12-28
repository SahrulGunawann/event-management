<?php


namespace Google\Service\Forms;

class DeleteItemRequest extends \Google\Model
{
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(DeleteItemRequest::class, 'Google_Service_Forms_DeleteItemRequest');
