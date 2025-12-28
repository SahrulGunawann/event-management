<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1ImageAnnotationContext extends \Google\Model
{
  
  public $pageNumber;
  
  public $uri;

  
  public function setPageNumber($pageNumber)
  {
    $this->pageNumber = $pageNumber;
  }
  
  public function getPageNumber()
  {
    return $this->pageNumber;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudVisionV1p4beta1ImageAnnotationContext::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1ImageAnnotationContext');
