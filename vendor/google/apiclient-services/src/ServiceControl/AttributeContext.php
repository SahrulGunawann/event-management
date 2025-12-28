<?php


namespace Google\Service\ServiceControl;

class AttributeContext extends \Google\Collection
{
  protected $collection_key = 'extensions';
  protected $apiType = Api::class;
  protected $apiDataType = '';
  protected $destinationType = Peer::class;
  protected $destinationDataType = '';
  
  public $extensions;
  protected $originType = Peer::class;
  protected $originDataType = '';
  protected $requestType = Request::class;
  protected $requestDataType = '';
  protected $resourceType = ServicecontrolResource::class;
  protected $resourceDataType = '';
  protected $responseType = Response::class;
  protected $responseDataType = '';
  protected $sourceType = Peer::class;
  protected $sourceDataType = '';

  
  public function setApi(Api $api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
  }
  
  public function setDestination(Peer $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setOrigin(Peer $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setRequest(Request $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setResource(ServicecontrolResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResponse(Response $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
  
  public function setSource(Peer $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(AttributeContext::class, 'Google_Service_ServiceControl_AttributeContext');
