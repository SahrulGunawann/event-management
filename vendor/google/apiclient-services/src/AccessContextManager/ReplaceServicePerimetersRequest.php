<?php


namespace Google\Service\AccessContextManager;

class ReplaceServicePerimetersRequest extends \Google\Collection
{
  protected $collection_key = 'servicePerimeters';
  
  public $etag;
  protected $servicePerimetersType = ServicePerimeter::class;
  protected $servicePerimetersDataType = 'array';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setServicePerimeters($servicePerimeters)
  {
    $this->servicePerimeters = $servicePerimeters;
  }
  
  public function getServicePerimeters()
  {
    return $this->servicePerimeters;
  }
}


class_alias(ReplaceServicePerimetersRequest::class, 'Google_Service_AccessContextManager_ReplaceServicePerimetersRequest');
