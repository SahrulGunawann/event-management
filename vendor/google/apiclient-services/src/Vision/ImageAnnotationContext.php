<?php


namespace Google\Service\Vision;

class ImageAnnotationContext extends \Google\Model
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


class_alias(ImageAnnotationContext::class, 'Google_Service_Vision_ImageAnnotationContext');
