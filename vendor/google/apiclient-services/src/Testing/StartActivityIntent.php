<?php


namespace Google\Service\Testing;

class StartActivityIntent extends \Google\Collection
{
  protected $collection_key = 'categories';
  
  public $action;
  
  public $categories;
  
  public $uri;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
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


class_alias(StartActivityIntent::class, 'Google_Service_Testing_StartActivityIntent');
