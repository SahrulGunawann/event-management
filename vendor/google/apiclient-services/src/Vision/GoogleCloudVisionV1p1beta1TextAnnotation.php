<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p1beta1TextAnnotation extends \Google\Collection
{
  protected $collection_key = 'pages';
  protected $pagesType = GoogleCloudVisionV1p1beta1Page::class;
  protected $pagesDataType = 'array';
  
  public $text;

  
  public function setPages($pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudVisionV1p1beta1TextAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p1beta1TextAnnotation');
