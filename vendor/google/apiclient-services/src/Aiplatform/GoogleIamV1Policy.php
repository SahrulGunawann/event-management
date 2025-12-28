<?php


namespace Google\Service\Aiplatform;

class GoogleIamV1Policy extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $bindingsType = GoogleIamV1Binding::class;
  protected $bindingsDataType = 'array';
  
  public $etag;
  
  public $version;

  
  public function setBindings($bindings)
  {
    $this->bindings = $bindings;
  }
  
  public function getBindings()
  {
    return $this->bindings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleIamV1Policy::class, 'Google_Service_Aiplatform_GoogleIamV1Policy');
