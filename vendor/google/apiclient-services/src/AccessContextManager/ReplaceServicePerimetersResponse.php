<?php


namespace Google\Service\AccessContextManager;

class ReplaceServicePerimetersResponse extends \Google\Collection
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


class_alias(ReplaceServicePerimetersResponse::class, 'Google_Service_AccessContextManager_ReplaceServicePerimetersResponse');
