<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleApiHttpBody extends \Google\Collection
{
  protected $collection_key = 'extensions';
  
  public $contentType;
  
  public $data;
  
  public $extensions;

  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
}


class_alias(GoogleApiHttpBody::class, 'Google_Service_CloudMachineLearningEngine_GoogleApiHttpBody');
