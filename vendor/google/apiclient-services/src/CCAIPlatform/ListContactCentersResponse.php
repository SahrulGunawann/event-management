<?php


namespace Google\Service\CCAIPlatform;

class ListContactCentersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $contactCentersType = ContactCenter::class;
  protected $contactCentersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setContactCenters($contactCenters)
  {
    $this->contactCenters = $contactCenters;
  }
  
  public function getContactCenters()
  {
    return $this->contactCenters;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListContactCentersResponse::class, 'Google_Service_CCAIPlatform_ListContactCentersResponse');
