<?php


namespace Google\Service\CloudSearch;

class FolderAttribute extends \Google\Collection
{
  protected $collection_key = 'folder';
  protected $folderType = Folder::class;
  protected $folderDataType = 'array';

  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
}


class_alias(FolderAttribute::class, 'Google_Service_CloudSearch_FolderAttribute');
