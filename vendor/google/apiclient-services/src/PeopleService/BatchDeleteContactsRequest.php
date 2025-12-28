<?php


namespace Google\Service\PeopleService;

class BatchDeleteContactsRequest extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $resourceNames;

  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(BatchDeleteContactsRequest::class, 'Google_Service_PeopleService_BatchDeleteContactsRequest');
