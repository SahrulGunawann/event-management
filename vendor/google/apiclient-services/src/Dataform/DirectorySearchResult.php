<?php


namespace Google\Service\Dataform;

class DirectorySearchResult extends \Google\Model
{
  
  public $path;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(DirectorySearchResult::class, 'Google_Service_Dataform_DirectorySearchResult');
