<?php


namespace Google\Service\AccessContextManager;

class CommitServicePerimetersResponse extends \Google\Collection
{
  protected $collection_key = 'servicePerimeters';
  protected $servicePerimetersType = ServicePerimeter::class;
  protected $servicePerimetersDataType = 'array';

  
  public function setServicePerimeters($servicePerimeters)
  {
    $this->servicePerimeters = $servicePerimeters;
  }
  
  public function getServicePerimeters()
  {
    return $this->servicePerimeters;
  }
}


class_alias(CommitServicePerimetersResponse::class, 'Google_Service_AccessContextManager_CommitServicePerimetersResponse');
