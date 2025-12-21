<?php


namespace Google\Service\ServiceConsumerManagement;

class HttpRule extends \Google\Collection
{
  protected $collection_key = 'additionalBindings';
  protected $additionalBindingsType = HttpRule::class;
  protected $additionalBindingsDataType = 'array';
  
  public $body;
  protected $customType = CustomHttpPattern::class;
  protected $customDataType = '';
  
  public $delete;
  
  public $get;
  
  public $patch;
  
  public $post;
  
  public $put;
  
  public $responseBody;
  
  public $selector;

  
  public function setAdditionalBindings($additionalBindings)
  {
    $this->additionalBindings = $additionalBindings;
  }
  
  public function getAdditionalBindings()
  {
    return $this->additionalBindings;
  }
  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCustom(CustomHttpPattern $custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setDelete($delete)
  {
    $this->delete = $delete;
  }
  
  public function getDelete()
  {
    return $this->delete;
  }
  
  public function setGet($get)
  {
    $this->get = $get;
  }
  
  public function getGet()
  {
    return $this->get;
  }
  
  public function setPatch($patch)
  {
    $this->patch = $patch;
  }
  
  public function getPatch()
  {
    return $this->patch;
  }
  
  public function setPost($post)
  {
    $this->post = $post;
  }
  
  public function getPost()
  {
    return $this->post;
  }
  
  public function setPut($put)
  {
    $this->put = $put;
  }
  
  public function getPut()
  {
    return $this->put;
  }
  
  public function setResponseBody($responseBody)
  {
    $this->responseBody = $responseBody;
  }
  
  public function getResponseBody()
  {
    return $this->responseBody;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(HttpRule::class, 'Google_Service_ServiceConsumerManagement_HttpRule');
