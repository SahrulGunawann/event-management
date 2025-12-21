<?php


namespace Google\Service\Testing;

class IntentFilter extends \Google\Collection
{
  protected $collection_key = 'categoryNames';
  
  public $actionNames;
  
  public $categoryNames;
  
  public $mimeType;

  
  public function setActionNames($actionNames)
  {
    $this->actionNames = $actionNames;
  }
  
  public function getActionNames()
  {
    return $this->actionNames;
  }
  
  public function setCategoryNames($categoryNames)
  {
    $this->categoryNames = $categoryNames;
  }
  
  public function getCategoryNames()
  {
    return $this->categoryNames;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(IntentFilter::class, 'Google_Service_Testing_IntentFilter');
