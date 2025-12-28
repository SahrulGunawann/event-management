<?php


namespace Google\Service\ServiceConsumerManagement;

class Page extends \Google\Collection
{
  protected $collection_key = 'subpages';
  
  public $content;
  
  public $name;
  protected $subpagesType = Page::class;
  protected $subpagesDataType = 'array';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubpages($subpages)
  {
    $this->subpages = $subpages;
  }
  
  public function getSubpages()
  {
    return $this->subpages;
  }
}


class_alias(Page::class, 'Google_Service_ServiceConsumerManagement_Page');
