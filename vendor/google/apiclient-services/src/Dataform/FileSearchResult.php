<?php


namespace Google\Service\Dataform;

class FileSearchResult extends \Google\Model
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


class_alias(FileSearchResult::class, 'Google_Service_Dataform_FileSearchResult');
